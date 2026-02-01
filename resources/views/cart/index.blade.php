@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-semibold text-gray-900 mb-4">Shopping Cart</h1>

    @guest
        <div class="bg-[#e3f2fd] border border-[#90caf9] text-[#1565c0] px-4 py-3 rounded-lg mb-4 text-sm">
            You are not signed in. <a href="{{ route('login') }}" class="font-medium text-[#007185] hover:text-[#c7511f] underline">Sign in</a> to save your cart and sync across devices.
        </div>
    @endguest

    @if($cartItems->count() > 0)
        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Product</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Price</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Qty</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Subtotal</th>
                        <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach($cartItems as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($item->product->images->first())
                                        <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                    @else
                                        <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $item->product->name }}" class="w-16 h-16 object-cover rounded">
                                    @endif
                                    <div>
                                        <a href="{{ route('products.show', $item->product) }}" class="font-medium text-gray-900 hover:text-[#c7511f]">
                                            {{ $item->product->name }}
                                        </a>
                                        @auth
                                        @if(auth()->user()->isManagerOrAbove())
                                            <p class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</p>
                                        @endif
                                    @endauth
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
                                <form action="{{ route('cart.destroy', $item) }}" method="POST" class="inline" onsubmit="return confirm('Remove this item from your cart?');">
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

        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <span class="text-lg font-semibold text-gray-900">Subtotal:</span>
                <span class="text-2xl font-bold text-[#131921]">${{ number_format($total, 2) }}</span>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="text-[#007185] hover:text-[#c7511f] hover:underline px-4 py-2 text-sm font-medium">
                    Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST" class="inline" onsubmit="return confirm('Clear all items from your cart?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium px-4 py-2">
                        Clear Cart
                    </button>
                </form>
                @auth
                <a href="{{ route('checkout.index') }}" class="inline-block bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] text-[#131921] px-6 py-2 rounded font-semibold text-sm shadow-sm transition">
                    Proceed to Checkout
                </a>
                @else
                <a href="{{ route('login', ['redirect' => 'checkout.index']) }}" class="inline-block bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] text-[#131921] px-6 py-2 rounded font-semibold text-sm shadow-sm transition">
                    Sign in to Checkout
                </a>
                @endauth
            </div>
        </div>
    @else
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
            <p class="text-gray-500 text-lg mb-4">Your cart is empty.</p>
            <a href="{{ route('products.index') }}" class="inline-block bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] text-[#131921] px-6 py-2.5 rounded font-semibold text-sm shadow-sm transition">
                Continue Shopping
            </a>
        </div>
    @endif
</div>
@endsection
