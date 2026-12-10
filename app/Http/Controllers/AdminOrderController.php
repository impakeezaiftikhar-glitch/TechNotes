<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;

use App\Models\Order;

class AdminOrderController extends Controller
{


public function index(Request $request)
{
    $query = Order::with('items');

    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    $orders = $query->latest()->get();

    $totalOrders = Order::count();
    $pendingOrders = Order::where('status', 'pending')->count();
    $confirmedOrders = Order::where('status', 'confirmed')->count();
    $deliveredOrders = Order::where('status', 'delivered')->count();

    return view('admin.orders.index', compact(
        'orders',
        'totalOrders',
        'pendingOrders',
        'confirmedOrders',
        'deliveredOrders'
    ));
}



    public function show($id)
{
    $order = Order::with('items')->findOrFail($id);

    return view('admin.orders.show', compact('order'));
}


public function updateStatus(Request $request, $id)
{
    $data = $request->validate([
        'status' => 'required|in:pending,confirmed,processing,shipped,delivered,cancelled',
    ]);

    $order = Order::findOrFail($id);

    $order->update([
        'status' => $data['status'],
    ]);

    return redirect()->route('admin.orders.show', $order->id)
        ->with('success', 'Order status updated successfully.');
}


}
