@extends('layouts.app')

@section('title', 'SPStore - Sports Products Store')

@section('content')
<div class="mb-6">
    <div class="bg-linear-to-r from-blue-600 to-blue-800 text-white rounded-lg p-12 mb-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Welcome to SPStore</h1>
        <p class="text-xl mb-6">Your Ultimate Destination for Sports Products</p>
        <div class="flex justify-center gap-4">
            <a href="{{ route('products.index') }}" class="bg-white text-blue-600 px-6 py-3 rounded font-semibold hover:bg-gray-100">
                Shop Now
            </a>
            <a href="{{ route('categories.index') }}" class="bg-blue-500 text-white px-6 py-3 rounded font-semibold hover:bg-blue-400">
                Browse Categories
            </a>
        </div>
    </div>

    @if($categories->count() > 0)
        <div class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-900 mb-6">Shop by Category</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="bg-white rounded shadow p-6 hover:shadow-lg transition">
                        <div class="flex items-center gap-4">
                            @if($category->image)
                                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-16 h-16 object-cover rounded">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center">
                                    <span class="text-gray-400 text-2xl">🏃</span>
                                </div>
                            @endif
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 text-lg">{{ $category->name }}</h3>
                                <p class="text-sm text-gray-600 mt-1">{{ $category->products->count() }} products</p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if($featuredProducts->count() > 0)
        <div class="mb-12">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-semibold text-gray-900">Featured Products</h2>
                <a href="{{ route('products.index', ['featured' => 1]) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                    View All →
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredProducts as $product)
                    <div class="bg-white rounded shadow overflow-hidden hover:shadow-lg transition">
                        <a href="{{ route('products.show', $product) }}">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover">
                            @else
                                <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                    <span class="text-gray-400">No image</span>
                                </div>
                            @endif
                        </a>
                        <div class="p-4">
                            <a href="{{ route('products.show', $product) }}">
                                <h3 class="font-semibold text-gray-900 mb-2 hover:text-blue-600">{{ $product->name }}</h3>
                            </a>
                            <p class="text-sm text-gray-600 mb-2">{{ $product->category->name ?? 'Uncategorized' }}</p>
                            <div class="flex justify-between items-center mb-3">
                                <div>
                                    @if($product->sale_price)
                                        <span class="text-red-600 font-bold text-lg">${{ number_format($product->sale_price, 2) }}</span>
                                        <span class="text-gray-400 line-through text-sm ml-1">${{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="font-bold text-lg">${{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                @if($product->stock_quantity > 0)
                                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-xs">In Stock</span>
                                @else
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">Out of Stock</span>
                                @endif
                            </div>
                            @if($product->status && $product->stock_quantity > 0)
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm font-medium">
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
        <div class="bg-white rounded shadow p-12 text-center mb-12">
            <p class="text-gray-500 text-lg mb-4">No featured products available</p>
            <a href="{{ route('products.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700 inline-block">
                Browse All Products
            </a>
        </div>
    @endif

    <div class="bg-gray-50 rounded-lg p-8 text-center">
        <h2 class="text-2xl font-semibold text-gray-900 mb-4">Why Choose SPStore?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">
            <div>
                <div class="text-4xl mb-3">🚚</div>
                <h3 class="font-semibold text-gray-900 mb-2">Fast Shipping</h3>
                <p class="text-gray-600 text-sm">Quick and reliable delivery to your doorstep</p>
            </div>
            <div>
                <div class="text-4xl mb-3">✅</div>
                <h3 class="font-semibold text-gray-900 mb-2">Quality Products</h3>
                <p class="text-gray-600 text-sm">Only the best sports products from trusted brands</p>
            </div>
            <div>
                <div class="text-4xl mb-3">💳</div>
                <h3 class="font-semibold text-gray-900 mb-2">Secure Payment</h3>
                <p class="text-gray-600 text-sm">Safe and secure payment processing</p>
            </div>
        </div>
    </div>
</div>
@endsection
