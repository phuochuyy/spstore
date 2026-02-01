@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="mb-8">
    {{-- Breadcrumb / Back --}}
    <div class="mb-4">
        <a href="{{ route('products.index') }}" class="text-sm text-[#007185] hover:text-[#c7511f] hover:underline">← Back to Products</a>
        @auth
            @if(auth()->user()->canManageProducts())
                <span class="text-gray-300 mx-2">|</span>
                <a href="{{ route('products.edit', $product) }}" class="text-sm text-[#007185] hover:text-[#c7511f] hover:underline">Edit product</a>
            @endif
        @endauth
    </div>

    {{-- Main product layout: image left, buy box right --}}
    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden mb-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 p-6">
            {{-- Image gallery --}}
            <div class="space-y-3">
                <div class="aspect-square bg-gray-50 rounded-lg overflow-hidden flex items-center justify-center">
                    @if($product->images->where('is_primary', true)->first())
                        @php $primary = $product->images->where('is_primary', true)->first(); @endphp
                        <img id="main-product-image" src="{{ asset('storage/' . $primary->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                    @elseif($product->images->first())
                        <img id="main-product-image" src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-contain" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                    @else
                        <img id="main-product-image" src="{{ asset('images/placeholder.svg') }}" alt="{{ $product->name }}" class="w-full h-full object-contain">
                    @endif
                </div>
                @if($product->images->count() > 1)
                    <div class="flex gap-2 overflow-x-auto pb-1">
                        @foreach($product->images as $image)
                            <button type="button" class="shrink-0 w-16 h-16 rounded border-2 border-gray-200 hover:border-[#febd69] focus:border-[#febd69] focus:outline-none overflow-hidden transition" onclick="document.getElementById('main-product-image').src='{{ asset('storage/' . $image->image_path) }}'">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="" class="w-full h-full object-cover" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Buy box & key info --}}
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-900 mb-2 leading-tight">{{ $product->name }}</h1>
                <p class="text-sm text-gray-500 mb-4">{{ $product->category->name ?? 'Uncategorized' }}@if($product->brand) · {{ $product->brand }}@endif</p>

                {{-- Price --}}
                <div class="mb-4">
                    @if($product->sale_price)
                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->sale_price, 2) }}</span>
                        <span class="text-gray-400 line-through text-lg ml-2">${{ number_format($product->price, 2) }}</span>
                    @else
                        <span class="text-2xl font-bold text-gray-900">${{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                {{-- Availability --}}
                @if($product->stock_quantity > 0)
                    <p class="text-sm text-green-600 font-medium mb-4">In Stock</p>
                @else
                    <p class="text-sm text-red-600 font-medium mb-4">Out of Stock</p>
                @endif

                {{-- Add to cart --}}
                @if($product->status && $product->stock_quantity > 0)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="flex flex-wrap items-end gap-3 mb-6">
                        @csrf
                        <div>
                            <label for="qty" class="block text-xs font-medium text-gray-500 mb-1">Qty</label>
                            <input type="number" id="qty" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-20 border border-gray-300 rounded px-3 py-2 text-sm bg-white text-gray-900 focus:ring-2 focus:ring-[#febd69] focus:border-[#febd69]">
                        </div>
                        <button type="submit" class="bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] text-[#131921] px-6 py-2.5 rounded font-semibold text-sm shadow-sm transition">
                            Add to Cart
                        </button>
                    </form>
                @endif

                {{-- Quick specs --}}
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm border-t border-gray-100 pt-4">
                    <div class="flex justify-between sm:block">
                        <dt class="text-gray-500">Category</dt>
                        <dd class="text-gray-900 font-medium">{{ $product->category->name ?? '-' }}</dd>
                    </div>
                    @if($product->brand)
                        <div class="flex justify-between sm:block">
                            <dt class="text-gray-500">Brand</dt>
                            <dd class="text-gray-900 font-medium">{{ $product->brand }}</dd>
                        </div>
                    @endif
                    @auth
                        @if(auth()->user()->isManagerOrAbove())
                            <div class="flex justify-between sm:block">
                                <dt class="text-gray-500">SKU</dt>
                                <dd class="text-gray-900 font-medium">{{ $product->sku }}</dd>
                            </div>
                            <div class="flex justify-between sm:block">
                                <dt class="text-gray-500">Stock</dt>
                                <dd class="text-gray-900 font-medium">{{ $product->stock_quantity }}</dd>
                            </div>
                        @endif
                    @endauth
                </dl>
            </div>
        </div>
    </div>

    {{-- Description --}}
    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
        <h2 class="text-lg font-bold text-gray-900 mb-3">Product Description</h2>
        <div class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $product->description ?: 'No description available.' }}</div>
    </div>

    {{-- Admin/Manager: extra info --}}
    @auth
        @if(auth()->user()->isManagerOrAbove())
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                <h2 class="text-sm font-bold text-gray-700 mb-3">Details</h2>
                <div class="flex flex-wrap gap-3 text-sm">
                    <span class="inline-flex items-center gap-1">
                        <span class="text-gray-500">Status</span>
                        @if($product->status)
                            <span class="bg-green-100 text-green-800 px-2 py-0.5 rounded">Active</span>
                        @else
                            <span class="bg-red-100 text-red-800 px-2 py-0.5 rounded">Inactive</span>
                        @endif
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <span class="text-gray-500">Featured</span>
                        <span class="text-gray-900">{{ $product->featured ? 'Yes' : 'No' }}</span>
                    </span>
                    <span class="text-gray-500">Created {{ $product->created_at->format('M j, Y') }}</span>
                </div>
            </div>
        @endif
    @endauth
</div>
@endsection
