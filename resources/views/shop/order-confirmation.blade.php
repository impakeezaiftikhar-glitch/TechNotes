<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Order #{{ $order->id }} - TechNotes</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --ink: #1b2430;
            --muted: #6b7280;
            --line: #e3e6ea;
            --desk: #eceef1;
            --top: #f3f4f6;
            --accent: #0f766e;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--desk);
            color: var(--ink);
            font-family: 'IBM Plex Sans', Arial, sans-serif;
            font-size: 15px;
            line-height: 1.45;
        }

        .page {
            padding: 28px 14px 40px;
        }

        /* The receipt box */
        .receipt {
            max-width: 460px;
            margin: 0 auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 6px 24px rgba(27, 36, 48, .12);
            overflow: hidden;
        }

        /* Top section */
        .top {
            background: var(--top);
            padding: 26px 24px 22px;
        }

        .brand {
            text-align: center;
            font-weight: 700;
            font-size: 15px;
            color: var(--accent);
            margin-bottom: 10px;
        }

        .order-title {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            margin: 0;
        }

        .order-sub {
            text-align: center;
            font-size: 13px;
            color: var(--muted);
            margin: 4px 0 20px;
        }

        .place {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            margin-top: 14px;
        }

        .place svg {
            flex: none;
            margin-top: 3px;
        }

        .place-label {
            font-size: 13px;
            color: var(--muted);
        }

        .place-value {
            font-weight: 500;
            word-break: break-word;
        }

        /* Sections */
        .section {
            padding: 20px 24px;
            border-bottom: 1px solid var(--line);
        }

        .section:last-of-type { border-bottom: 0; }

        .section-heading {
            font-weight: 700;
            margin: 0 0 12px;
        }

        /* Items */
        .item {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 14px;
        }

        .item:last-child { margin-bottom: 0; }

        .item-name { font-weight: 600; }

        .item-qty {
            margin-right: 8px;
        }

        .item-meta {
            font-size: 13px;
            color: var(--muted);
            margin-top: 1px;
        }

        .item-price {
            white-space: nowrap;
            font-weight: 500;
        }

        /* Money rows */
        .row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 6px 0;
            color: var(--muted);
        }

        .row .amount { color: var(--ink); white-space: nowrap; }

        .row.total {
            color: var(--ink);
            font-weight: 700;
            font-size: 16px;
        }

        /* Payment */
        .pay {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .pay-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pay-icon {
            width: 34px;
            height: 24px;
            border: 1px solid var(--line);
            border-radius: 4px;
            background: #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pay-amount { font-weight: 500; white-space: nowrap; }

        /* Customer */
        .info-line { margin-bottom: 4px; word-break: break-word; }
        .info-line:last-child { margin-bottom: 0; }

        /* Button */
        .cta {
            padding: 4px 24px 26px;
        }

        .btn-shop {
            display: block;
            text-align: center;
            background: var(--ink);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            padding: 14px 20px;
            border-radius: 999px;
            transition: background .15s;
        }

        .btn-shop:hover { background: #000; color: #fff; }

        .btn-shop:focus-visible {
            outline: 3px solid var(--accent);
            outline-offset: 2px;
        }

        @media (max-width: 480px) {
            .page { padding: 0; }
            .receipt { border-radius: 0; box-shadow: none; min-height: 100vh; }
        }
    </style>
</head>

<body>

<div class="page">
    <main class="receipt">

        <!-- Top: order number, date, from / to -->
        <header class="top">
            <div class="brand">TechNotes</div>

            <h1 class="order-title">Order #{{ $order->id }}</h1>
            <p class="order-sub">Placed on {{ $order->created_at->format('d M Y, h:i A') }}</p>

            <div class="place">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/>
                    <circle cx="12" cy="9.5" r="2.5"/>
                </svg>
                <div>
                    <div class="place-label">Order from</div>
                    <div class="place-value">TechNotes</div>
                </div>
            </div>

            <div class="place">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path d="M12 21s7-6.2 7-11.5A7 7 0 0 0 5 9.5C5 14.8 12 21 12 21z"/>
                    <circle cx="12" cy="9.5" r="2.5"/>
                </svg>
                <div>
                    <div class="place-label">Delivered to</div>
                    
<div class="place-value">
    @if($order->items->contains('book_format', 'physical'))
        {{ $order->address }}, {{ $order->city }}, Pakistan
    @else
        No delivery needed for this order
    @endif
</div>

                </div>
            </div>
        </header>

        <!-- Items -->
        <section class="section">
            @foreach($order->items as $item)
                <div class="item">
                    <div>
                        <div class="item-name">
                            <span class="item-qty">{{ $item->quantity }}x</span>{{ $item->product_name }}
                        </div>
                        <div class="item-meta">
                            {{ ucfirst($item->book_format ?? 'N/A') }}
                            @if($item->quantity > 1)
                                &middot; Rs. {{ number_format($item->price, 2) }} each
                            @endif
                        </div>
                    </div>
                    <div class="item-price">Rs. {{ number_format($item->total, 2) }}</div>
                </div>
            @endforeach
        </section>

        <!-- Totals -->
        <section class="section">
            <div class="row">
                <span>Subtotal</span>
                <span class="amount">Rs. {{ number_format($order->subtotal, 2) }}</span>
            </div>
            <div class="row">
                <span>Delivery fee</span>
                <span class="amount">Rs. {{ number_format($order->delivery_charges, 2) }}</span>
            </div>
            <div class="row total">
                <span>Total</span>
                <span class="amount">Rs. {{ number_format($order->total, 2) }}</span>
            </div>
        </section>

        

<!-- Payment Method -->
<section class="section">

    <h2 class="section-heading">Payment Method</h2>

    <div class="pay">

        <div class="pay-left">
            <span class="pay-icon" aria-hidden="true">
                <svg width="16" height="12" viewBox="0 0 16 12"
                     fill="none" stroke="#6b7280" stroke-width="1.2">
                    <rect x="0.6" y="0.6" width="14.8" height="10.8" rx="1.5"/>
                    <circle cx="8" cy="6" r="2"/>
                </svg>
            </span>

            <span>
                {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}
            </span>
        </div>

        <span class="pay-amount">
            Amount Due: Rs. {{ number_format($order->total, 2) }}
        </span>

    </div>

</section>



        <!-- Customer -->
        <section class="section">
            <h2 class="section-heading">Customer details</h2>
            <div class="info-line">{{ $order->customer_name }}</div>
            <div class="info-line">{{ $order->phone }}</div>
            <div class="info-line">{{ $order->email }}</div>
        </section>

        <div class="cta">
            <a href="{{ route('shop.index') }}" class="btn-shop">Continue shopping</a>
        </div>

    </main>
</div>

@if(session('order_success'))
<script>
    localStorage.removeItem('shopCart');

    document.addEventListener('DOMContentLoaded', function () {
        Swal.fire({
            icon: 'success',
            title: 'Order Placed Successfully!',
            text: @json(session('order_success')),
            confirmButtonText: 'OK',
            confirmButtonColor: '#212529'
        });
    });
</script>
@endif

</body>
</html>