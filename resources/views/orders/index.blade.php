@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 mb-4">My Orders</h1>

    @if($orders->isEmpty())
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">You have no orders yet.</p>
            <a href="{{ route('products.index') }}" class="text-[#007185] hover:text-[#c7511f] font-medium">Continue Shopping</a>
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
            <ul class="divide-y divide-gray-200">
                @foreach($orders as $order)
                    <li class="p-4 hover:bg-gray-50">
                        <a href="{{ route('orders.show', $order) }}" class="flex flex-wrap items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-gray-900">{{ $order->order_number }}</p>
                                <p class="text-sm text-gray-500">{{ $order->created_at->format('M j, Y H:i') }}</p>
                            </div>
                            <div class="flex items-center gap-4">
                                <span class="text-sm font-medium text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                                <span class="px-2 py-1 rounded text-xs font-medium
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
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="p-4 border-t border-gray-200">
                {{ $orders->links() }}
            </div>
        </div>
    @endif
</div>
@endsection
