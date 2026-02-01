@extends('layouts.app')

@section('title', 'Orders')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold text-gray-900">Orders</h1>
        <a href="{{ route('staff.dashboard') }}" class="text-sm text-[#007185] hover:text-[#c7511f]">← Dashboard</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg p-4 mb-4">
        <form method="GET" action="{{ route('staff.orders.index') }}" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Order #, email, phone" class="border border-gray-300 rounded px-3 py-2 text-sm w-48">
            <select name="status" class="border border-gray-300 rounded px-3 py-2 text-sm">
                <option value="">All statuses</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
                <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
                <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-gray-700 text-white px-4 py-2 rounded text-sm hover:bg-gray-800">Filter</button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Order</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Customer</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Total</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Date</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('orders.show', $order) }}" class="font-medium text-[#007185] hover:text-[#c7511f]">{{ $order->order_number }}</a>
                        </td>
                        <td class="px-4 py-3 text-sm">{{ $order->email }}</td>
                        <td class="px-4 py-3 text-sm font-semibold">${{ number_format($order->total_amount, 2) }}</td>
                        <td class="px-4 py-3">
                            <form action="{{ route('staff.orders.update-status', $order) }}" method="POST" class="inline">
                                @csrf
                                @method('PATCH')
                                <select name="status" onchange="this.form.submit()" class="text-sm border border-gray-300 rounded px-2 py-1
                                    @if($order->status === 'pending') bg-yellow-50
                                    @elseif($order->status === 'processing') bg-blue-50
                                    @elseif($order->status === 'shipped') bg-purple-50
                                    @elseif($order->status === 'delivered') bg-green-50
                                    @elseif($order->status === 'cancelled') bg-red-50
                                    @endif">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                    <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-500">{{ $order->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('orders.show', $order) }}" class="text-sm text-[#007185] hover:text-[#c7511f]">View</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4 border-t">{{ $orders->links() }}</div>
    </div>
</div>
@endsection
