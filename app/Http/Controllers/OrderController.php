<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\SafepayService;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:30',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'payment' => 'required|in:cash_on_delivery',
            'cart_data' => 'required|json',
        ]);

        $cart = json_decode($data['cart_data'], true);

        if (!is_array($cart) || empty($cart)) {
            throw ValidationException::withMessages([
                'cart_data' => 'Your cart is empty.',
            ]);
        }

        $order = DB::transaction(function () use ($data, $cart) {

            $orderProducts = [];
            $subtotal = 0;
            $hasPhysicalBook = false;
            $physicalQuantities = [];
            $lockedProducts = [];

            foreach ($cart as $item) {

                $validatedItem = validator($item, [
                    'id' => 'required|integer|exists:products,id',
                    'quantity' => 'required|integer|min:1|max:100',
                    'format' => 'nullable|in:physical,digital',
                ])->validate();

                $productId = $validatedItem['id'];

                // Lock product while checking stock
                if (!isset($lockedProducts[$productId])) {
                    $lockedProducts[$productId] = Product::whereKey($productId)
                        ->lockForUpdate()
                        ->firstOrFail();
                }

                $product = $lockedProducts[$productId];

                if ($product->status !== 'active') {
                    throw ValidationException::withMessages([
                        'cart_data' => $product->name . ' is not available.',
                    ]);
                }

                $format = $validatedItem['format'] ?? $product->book_type;

                if (
                    !in_array($format, ['physical', 'digital']) ||
                    ($product->book_type !== 'both' &&
                     $format !== $product->book_type)
                ) {
                    throw ValidationException::withMessages([
                        'cart_data' => 'Invalid book format for ' . $product->name,
                    ]);
                }

                $quantity = $validatedItem['quantity'];
                $price = $product->price;
                $itemTotal = $price * $quantity;

                $subtotal += $itemTotal;

                if ($format === 'physical') {
                    $hasPhysicalBook = true;

                    $physicalQuantities[$productId] =
                        ($physicalQuantities[$productId] ?? 0) + $quantity;
                }

                $orderProducts[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'format' => $format,
                    'price' => $price,
                    'total' => $itemTotal,
                ];
            }

            // Check physical book stock
            foreach ($physicalQuantities as $productId => $quantity) {

                $product = $lockedProducts[$productId];

                if ($product->stock < $quantity) {
                    throw ValidationException::withMessages([
                        'cart_data' => 'Insufficient stock for ' . $product->name,
                    ]);
                }
            }

            // Physical orders require delivery address
            if ($hasPhysicalBook) {
                validator($data, [
                    'address' => 'required|string',
                    'city' => 'required|string|max:100',
                ])->validate();
            }

            $deliveryCharges = $hasPhysicalBook ? 100 : 0;

            $order = Order::create([
                'customer_name' => $data['customer_name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'address' => $data['address'] ?? null,
                'city' => $data['city'] ?? null,
                'subtotal' => $subtotal,
                'delivery_charges' => $deliveryCharges,
                'total' => $subtotal + $deliveryCharges,
                'payment_method' => $data['payment'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($orderProducts as $item) {

                $product = $item['product'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'vendor_id' => $product->vendor_id,
                    'product_name' => $product->name,
                    'unit' => $product->unit ?? 'copy',
                    'book_format' => $item['format'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'total' => $item['total'],
                ]);
            }

            // Reduce stock only for physical books
            foreach ($physicalQuantities as $productId => $quantity) {
                $lockedProducts[$productId]->decrement('stock', $quantity);
            }

            return $order;
        });

        session(['last_order_id' => $order->id]);

return redirect()->route('shop.order.confirmation', [
    'id' => $order->id
])->with('order_success', 'Thank you for shopping with TechNotes. Your order has been received.');
    }

    public function confirmation($id)
{
    // Allow customer to view only their latest order
    if (session('last_order_id') != $id) {
        abort(403);
    }

    $order = Order::with('items.product')->findOrFail($id);

    return view('shop.order-confirmation', compact('order'));
}


    /**
     * Verify Safepay webhook signature.
     */
    private function verifySafepaySignature(Request $request): bool
    {
        $signature = $request->header('X-SFPY-SIGNATURE');
        $secret = config('safepay.webhook_secret');

        if (empty($signature) || empty($secret)) {
            return false;
        }

        // Get the original request body
        $payload = $request->getContent();

        // Generate HMAC-SHA512 signature
        $expectedSignature = hash_hmac(
            'sha512',
            $payload,
            $secret
        );

        // Compare signatures securely
        return hash_equals(
            $expectedSignature,
            strtolower(trim($signature))
        );
    }


    /**
     * Receive Safepay webhook notifications.
     */
   
public function safepayWebhook(Request $request)
{
    // 1. Verify that the request really came from Safepay.
    if (!$this->verifySafepaySignature($request)) {
        return response('Invalid signature.', 401);
    }

    $event = json_decode($request->getContent(), true);

    if (!is_array($event) || empty($event['type'])) {
        return response('Invalid webhook payload.', 400);
    }

    $eventType = $event['type'];
    $paymentData = $event['data'] ?? [];

    // 2. Find our order using Safepay's tracker token.
    $tracker = $paymentData['tracker'] ?? null;

    if (!$tracker) {
        return response('Tracker missing.', 400);
    }

    $order = Order::where('safepay_tracker', $tracker)->first();

    if (!$order) {
        return response('Order not found.', 404);
    }

    // 3. Process successful payment.
    if ($eventType === 'payment.succeeded') {

        $expectedAmount = (int) round((float) $order->total * 100);
        $receivedAmount = (int) ($paymentData['amount'] ?? 0);
        $currency = $paymentData['currency'] ?? '';

        if (
            $receivedAmount !== $expectedAmount ||
            $currency !== 'PKR'
        ) {
            report(new \RuntimeException(
                'Safepay amount or currency mismatch for order #' . $order->id
            ));

            return response('Payment details mismatch.', 400);
        }

        DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent duplicate webhook deliveries from deducting stock twice.
            if ($lockedOrder->payment_status === 'paid') {
                return;
            }

            $items = $lockedOrder->items()->get();

            $hasStockIssue = false;

            // Check physical book stock before deducting anything.
            foreach ($items as $item) {
                if ($item->book_format !== 'physical') {
                    continue;
                }

                $product = Product::whereKey($item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (!$product || $product->stock < $item->quantity) {
                    $hasStockIssue = true;
                    break;
                }
            }

            // Payment is confirmed even if stock needs admin attention.
            $lockedOrder->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => $hasStockIssue ? 'pending' : 'confirmed',
            ]);

            // Deduct stock only when all physical items are available.
            if (!$hasStockIssue) {
                foreach ($items as $item) {
                    if ($item->book_format === 'physical') {
                        Product::whereKey($item->product_id)
                            ->decrement('stock', $item->quantity);
                    }
                }
            } else {
                report(new \RuntimeException(
                    'Payment received but stock needs review for order #' .
                    $lockedOrder->id
                ));
            }
        });
    }

    // 4. Process failed payment.
    elseif ($eventType === 'payment.failed') {

        DB::transaction(function () use ($order) {

            $lockedOrder = Order::whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Do not overwrite a successful payment with a delayed failure event.
            if ($lockedOrder->payment_status === 'pending') {
                $lockedOrder->update([
                    'payment_status' => 'failed',
                    'status' => 'cancelled',
                ]);
            }
        });
    }

    // Acknowledge other valid event types without changing the order.
    return response('Webhook received.', 200);
}


    /**
     * Handle customer return after Safepay checkout.
     */
    public function safepaySuccess(Request $request, SafepayService $safepay)
{
    // Safepay returns the tracker token in the URL.
    $trackerToken = $request->query('tracker');

    if (!$trackerToken) {
        return response('Safepay tracker is missing.', 400);
    }

    try {
        // Verify the payment tracker with Safepay.
        $trackerResponse = $safepay->fetchPaymentTracker($trackerToken);

        // Safepay's response stores the state at data.state.
        $trackerState = $trackerResponse['data']['state'] ?? null;

        if ($trackerState !== 'TRACKER_ENDED') {
            return response(
                'Your payment is not yet confirmed. Please try again later.',
                202
            );
        }

        // Find the order associated with this tracker.
        $order = Order::where('safepay_tracker', $trackerToken)->first();

        if (!$order) {
            return response('Order not found.', 404);
        }

        // Allow this customer to open their order confirmation page.
        session(['last_order_id' => $order->id]);

        return redirect()
            ->route('shop.order.confirmation', ['id' => $order->id])
            ->with(
                'order_success',
                'Safepay checkout completed. Your payment confirmation is being processed.'
            );

    } catch (\Throwable $e) {
        report($e);

        return response(
            'We could not verify your payment right now. Please try again shortly.',
            503
        );
    }
}

    /**
     * Handle customer cancellation of Safepay checkout.
     */
    public function safepayCancel()
    {
        return response(
            'Your payment was cancelled. No payment has been confirmed. You can return to TechNotes and try again.',
            200
        );
    }


public function safepayCheckout(Request $request, SafepayService $safepay)
{
    $data = $request->validate([
        'customer_name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:30',
        'address' => 'nullable|string',
        'city' => 'nullable|string|max:100',
        'payment' => 'required|in:safepay',
        'cart_data' => 'required|json',
    ]);

    $cart = json_decode($data['cart_data'], true);

    if (!is_array($cart) || empty($cart)) {
        throw ValidationException::withMessages([
            'cart_data' => 'Your cart is empty.',
        ]);
    }

    // Create the pending order and its items.
    $order = DB::transaction(function () use ($data, $cart) {

        $orderProducts = [];
        $subtotal = 0;
        $hasPhysicalBook = false;
        $physicalQuantities = [];
        $lockedProducts = [];

        foreach ($cart as $item) {
            $validatedItem = validator($item, [
                'id' => 'required|integer|exists:products,id',
                'quantity' => 'required|integer|min:1|max:100',
                'format' => 'nullable|in:physical,digital',
            ])->validate();

            $productId = $validatedItem['id'];

            if (!isset($lockedProducts[$productId])) {
                $lockedProducts[$productId] = Product::whereKey($productId)
                    ->lockForUpdate()
                    ->firstOrFail();
            }

            $product = $lockedProducts[$productId];

            if ($product->status !== 'active') {
                throw ValidationException::withMessages([
                    'cart_data' => $product->name . ' is not available.',
                ]);
            }

            $format = $validatedItem['format'] ?? $product->book_type;

            if (
                !in_array($format, ['physical', 'digital']) ||
                ($product->book_type !== 'both' &&
                 $format !== $product->book_type)
            ) {
                throw ValidationException::withMessages([
                    'cart_data' => 'Invalid book format for ' . $product->name,
                ]);
            }

            $quantity = $validatedItem['quantity'];
            $price = $product->price;
            $itemTotal = $price * $quantity;

            $subtotal += $itemTotal;

            if ($format === 'physical') {
                $hasPhysicalBook = true;
                $physicalQuantities[$productId] =
                    ($physicalQuantities[$productId] ?? 0) + $quantity;
            }

            $orderProducts[] = [
                'product' => $product,
                'quantity' => $quantity,
                'format' => $format,
                'price' => $price,
                'total' => $itemTotal,
            ];
        }

        // Check stock, but do not deduct it before payment.
        foreach ($physicalQuantities as $productId => $quantity) {
            if ($lockedProducts[$productId]->stock < $quantity) {
                throw ValidationException::withMessages([
                    'cart_data' => 'Insufficient stock for ' .
                        $lockedProducts[$productId]->name,
                ]);
            }
        }

        if ($hasPhysicalBook) {
            validator($data, [
                'address' => 'required|string',
                'city' => 'required|string|max:100',
            ])->validate();
        }

        $deliveryCharges = $hasPhysicalBook ? 100 : 0;

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'address' => $data['address'] ?? null,
            'city' => $data['city'] ?? null,
            'subtotal' => $subtotal,
            'delivery_charges' => $deliveryCharges,
            'total' => $subtotal + $deliveryCharges,
            'payment_method' => 'safepay',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        foreach ($orderProducts as $item) {
            $product = $item['product'];

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'vendor_id' => $product->vendor_id,
                'product_name' => $product->name,
                'unit' => $product->unit ?? 'copy',
                'book_format' => $item['format'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'total' => $item['total'],
            ]);
        }

        return $order;
    });

    try {
        // Safepay expects the amount in the smallest currency unit.
        $amountInPaisa = (int) round((float) $order->total * 100);

        $trackerToken = $safepay->createPaymentTracker(
            $amountInPaisa,
            $order->id
        );

        $order->update([
            'safepay_tracker' => $trackerToken,
        ]);

        $authToken = $safepay->createAuthToken();

        $checkoutUrl = $safepay->createCheckoutUrl(
            $trackerToken,
            $authToken,
            route('safepay.success'),
            route('safepay.cancel')
        );

        return redirect()->away($checkoutUrl);

    } catch (\Throwable $e) {

        $order->update([
            'payment_status' => 'failed',
            'status' => 'cancelled',
        ]);

        report($e);

        return back()->withInput()->withErrors([
            'payment' => 'Unable to start Safepay checkout. Please try again.',
        ]);
    }
}




}
