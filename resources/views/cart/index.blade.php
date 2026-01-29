@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-900 mb-4">Shopping Cart</h1>

    @if($cartItems->count() > 0)
        <div class="bg-white rounded shadow overflow-hidden mb-6">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Product</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Price</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Quantity</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Total</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->product->images->first())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                    @else
                                        <div class="w-16 h-16 bg-gray-200 rounded"></div>
                                    @endif
                                    <div>
                                        <a href="{{ route('products.show', $item->product) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                            {{ $item->product->name }}
                                        </a>
                                        <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($item->product->sale_price)
                                    <span class="text-red-600 font-semibold">${{ number_format($item->product->sale_price, 2) }}</span>
                                    <span class="text-gray-400 line-through text-xs ml-1">${{ number_format($item->product->price, 2) }}</span>
                                @else
                                    <span class="font-semibold">${{ number_format($item->product->price, 2) }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock_quantity }}" class="w-20 border rounded px-2 py-1 text-sm" onchange="this.form.submit()">
                                </form>
                            </td>
                            <td class="px-4 py-3 text-sm font-semibold">
                                ${{ number_format($item->total, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Remove this item from cart?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="bg-white rounded shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <span class="text-lg font-semibold text-gray-900">Total:</span>
                <span class="text-2xl font-bold text-gray-900">${{ number_format($total, 2) }}</span>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded hover:bg-gray-300">
                    Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST" class="inline" onsubmit="return confirm('Clear all items from cart?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Clear Cart
                    </button>
                </form>
                <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Proceed to Checkout
                </button>
            </div>
        </div>
    @else
        <div class="bg-white rounded shadow p-12 text-center">
            <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
            <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 inline-block">
                Start Shopping
            </a>
        </div>
    @endif
</div>
@endsection
