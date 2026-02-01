@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="max-w-4xl mx-auto mb-6">
    <div class="flex flex-wrap justify-between items-center mb-4">
        <div>
            <a href="{{ route('orders.index') }}" class="text-sm text-[#007185] hover:text-[#c7511f] hover:underline">← My Orders</a>
            <h1 class="text-2xl font-bold text-gray-900 mt-2">Order {{ $order->order_number }}</h1>
            <p class="text-sm text-gray-500">{{ $order->created_at->format('M j, Y H:i') }}</p>
        </div>
        <span class="px-3 py-1.5 rounded text-sm font-medium
            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
            @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
            @elseif($order->status === 'delivered') bg-green-100 text-green-800
            @elseif($order->status === 'cancelled') bg-red-100 text-red-800
            @else bg-gray-100 text-gray-800
            @endif">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Items</h2>
            <ul class="space-y-4">
                @foreach($order->items as $item)
                    <li class="flex gap-3">
                        @if($item->product && $item->product->images->first())
                            <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="" class="w-16 h-16 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                        @else
                            <img src="{{ asset('images/placeholder.svg') }}" alt="" class="w-16 h-16 object-cover rounded">
                        @endif
                        <div class="flex-1 min-w-0">
                            <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} × ${{ number_format($item->price, 2) }}</p>
                        </div>
                        <span class="font-semibold">${{ number_format($item->subtotal, 2) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Summary</h2>
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between"><dt class="text-gray-500">Subtotal</dt><dd>${{ number_format($order->subtotal, 2) }}</dd></div>
                    <div class="flex justify-between"><dt class="text-gray-500">Shipping</dt><dd>${{ number_format($order->shipping_amount, 2) }}</dd></div>
                    @if($order->discount_amount > 0)
                        <div class="flex justify-between text-green-600"><dt>Discount</dt><dd>-${{ number_format($order->discount_amount, 2) }}</dd></div>
                    @endif
                    <div class="flex justify-between font-bold text-base pt-2 border-t"><dt>Total</dt><dd>${{ number_format($order->total_amount, 2) }}</dd></div>
                </dl>
            </div>

            @if($order->shippingAddress)
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Shipping Address</h2>
                    <p class="text-sm text-gray-700">{{ $order->shippingAddress->full_name }}</p>
                    <p class="text-sm text-gray-700">{{ $order->shippingAddress->full_address }}</p>
                    <p class="text-sm text-gray-700">{{ $order->shippingAddress->phone }}</p>
                </div>
            @endif

            @if($order->user_id === auth()->id() && $order->isPending())
                <form action="{{ route('orders.cancel', $order) }}" method="POST" onsubmit="return confirm('Cancel this order?');">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full text-red-600 hover:text-red-700 border border-red-300 hover:border-red-400 rounded-lg py-2 text-sm font-medium transition">Cancel Order</button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
