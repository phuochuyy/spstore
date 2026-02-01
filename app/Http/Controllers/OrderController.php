<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with(['items.product.images', 'shippingAddress', 'shippingMethod'])
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== Auth::id() && !Auth::user()->canProcessOrders()) {
            abort(403);
        }

        $order->load(['items.product.images', 'shippingAddress', 'shippingMethod', 'coupon']);

        return view('orders.show', compact('order'));
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$order->isPending()) {
            return back()->with('error', 'Only pending orders can be cancelled.');
        }

        $order->update(['status' => 'cancelled']);

        foreach ($order->items as $item) {
            $item->product->increment('stock_quantity', $item->quantity);
        }

        if ($order->coupon) {
            $order->coupon->decrement('used_count');
        }

        return back()->with('success', 'Order cancelled.');
    }

    /**
     * Staff/Manager: list all orders
     */
    public function list(Request $request)
    {
        $query = Order::with(['user', 'items', 'shippingMethod'])
            ->orderByDesc('created_at');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $orders = $query->paginate(15);

        return view('staff.orders.index', compact('orders'));
    }

    /**
     * Staff/Manager: update order status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', 'in:pending,processing,shipped,delivered,cancelled'],
        ]);

        $newStatus = $request->status;
        $oldStatus = $order->status;

        if ($newStatus === 'shipped' && $oldStatus !== 'processing') {
            return back()->with('error', 'Order must be processing before marking as shipped.');
        }

        $order->update(['status' => $newStatus]);

        if ($newStatus === 'shipped') {
            $order->update(['shipped_at' => now()]);
        }

        if ($newStatus === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
            foreach ($order->items as $item) {
                $item->product->increment('stock_quantity', $item->quantity);
            }
            if ($order->coupon) {
                $order->coupon->decrement('used_count');
            }
        }

        return back()->with('success', 'Order status updated.');
    }
}
