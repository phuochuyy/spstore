@extends('layouts.app')

@section('title', 'SPStore - Sports Shopping')

@section('content')
<div class="space-y-6">
    {{-- Hero banner (Amazon style: dark + CTA) --}}
    <div class="relative bg-gradient-to-r from-[#131921] via-[#232f3e] to-[#131921] rounded-lg overflow-hidden text-white p-6 md:p-10">
        <div class="relative z-10 max-w-2xl">
            <h1 class="text-2xl md:text-4xl font-bold mb-2">Welcome to SPStore</h1>
            <p class="text-sm md:text-lg text-gray-300 mb-4">Authentic sports gear & accessories, fast delivery.</p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-4 py-2.5 bg-[#febd69] hover:bg-[#f3a847] text-[#131921] font-semibold rounded text-sm transition">
                    Shop Now
                </a>
                <a href="{{ route('categories.index') }}" class="inline-flex items-center px-4 py-2.5 bg-white/10 hover:bg-white/20 border border-white/30 rounded text-sm transition">
                    Browse Categories
                </a>
            </div>
        </div>
    </div>

    {{-- Shop by Department (Amazon style categories) --}}
    @if($categories->count() > 0)
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-gray-900">Shop by Category</h2>
                <a href="{{ route('categories.index') }}" class="text-sm text-[#007185] hover:text-[#c7511f] hover:underline">See all</a>
            </div>
            <div class="p-4 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="flex flex-col items-center p-4 rounded-lg hover:bg-gray-50 border border-transparent hover:border-gray-200 transition text-center">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                        @else
                            <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $category->name }}" class="w-16 h-16 md:w-20 md:h-20 object-cover rounded">
                        @endif
                        <span class="mt-2 text-xs md:text-sm text-gray-700 font-medium line-clamp-2">{{ $category->name }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Featured / Today's Deals style --}}
    @if($featuredProducts->count() > 0)
        <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div class="px-4 py-3 border-b border-gray-200 flex justify-between items-center bg-gradient-to-r from-[#fff4e5] to-white">
                <h2 class="text-lg font-bold text-gray-900">Featured Products</h2>
                <a href="{{ route('products.index', ['featured' => 1]) }}" class="text-sm text-[#007185] hover:text-[#c7511f] hover:underline">See all</a>
            </div>
            <div class="p-4 grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-4">
                @foreach($featuredProducts as $product)
                    <div class="border border-gray-200 rounded-lg overflow-hidden hover:border-[#febd69] transition bg-white">
                        <a href="{{ route('products.show', $product) }}" class="block p-3">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-32 md:h-40 object-contain mx-auto" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                            @else
                                <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $product->name }}" class="w-full h-32 md:h-40 object-contain mx-auto">
                            @endif
                        </a>
                        <div class="p-3 pt-0">
                            <a href="{{ route('products.show', $product) }}" class="block text-sm text-gray-800 hover:text-[#c7511f] line-clamp-2 font-medium leading-tight">
                                {{ $product->name }}
                            </a>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $product->category->name ?? '' }}</p>
                            <div class="mt-2 flex items-baseline gap-1">
                                @if($product->sale_price)
                                    <span class="text-red-600 font-bold text-base">${{ number_format($product->sale_price, 2) }}</span>
                                    <span class="text-gray-400 text-xs line-through">${{ number_format($product->price, 2) }}</span>
                                @else
                                    <span class="text-gray-900 font-bold text-base">${{ number_format($product->price, 2) }}</span>
                                @endif
                            </div>
                            @if($product->stock_quantity > 0)
<p class="text-xs text-green-600 mt-0.5">In Stock</p>
                                @else
                                    <p class="text-xs text-red-600 mt-0.5">Out of Stock</p>
                            @endif
                            @if($product->status && $product->stock_quantity > 0)
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full py-1.5 px-2 bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] rounded text-[#131921] text-sm font-medium transition shadow-sm">
                                        Add to Cart
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg border border-gray-200 p-12 text-center">
            <p class="text-gray-500 mb-4">No featured products yet.</p>
            <a href="{{ route('products.index') }}" class="inline-block px-4 py-2 bg-[#febd69] hover:bg-[#f3a847] text-[#131921] font-semibold rounded text-sm transition">Browse All Products</a>
        </div>
    @endif

    {{-- Trust bar (Amazon style: delivery, returns, secure) --}}
    <div class="bg-white rounded-lg border border-gray-200 p-4 md:p-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left">
            <div class="flex flex-col md:flex-row items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#232f3e] text-white flex items-center justify-center text-xl shrink-0">🚚</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Fast Shipping</h3>
                    <p class="text-gray-600 text-xs mt-0.5">Delivery to your door, easy returns</p>
                </div>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#232f3e] text-white flex items-center justify-center text-xl shrink-0">✅</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Authentic</h3>
                    <p class="text-gray-600 text-xs mt-0.5">Trusted sports products</p>
                </div>
            </div>
            <div class="flex flex-col md:flex-row items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#232f3e] text-white flex items-center justify-center text-xl shrink-0">💳</div>
                <div>
                    <h3 class="font-bold text-gray-900 text-sm">Secure Payment</h3>
                    <p class="text-gray-600 text-xs mt-0.5">Secure, multiple payment methods</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
