@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
            <p class="text-sm text-gray-600 mt-1">Product Details</p>
        </div>
        <div class="flex gap-3">
            @auth
                @if(auth()->user()->canManageProducts())
                    <a href="{{ route('products.edit', $product) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Edit
                    </a>
                @endif
            @endauth
            <a href="{{ route('products.index') }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded hover:bg-gray-300">
                Back
            </a>
        </div>
    </div>

    @if($product->status && $product->stock_quantity > 0)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <form action="{{ route('cart.add', $product) }}" method="POST" class="flex items-end gap-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-24 border rounded px-3 py-2">
                </div>
                <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Add to Cart
                </button>
            </form>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Images</h2>
                @if($product->images->count() > 0)
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        @foreach($product->images as $image)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded">
                                @if($image->is_primary)
                                    <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">Primary</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 bg-gray-50 rounded">
                        <p class="text-gray-500">No images available</p>
                    </div>
                @endif
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
                <p class="text-gray-700 whitespace-pre-line">{{ $product->description ?: 'No description available' }}</p>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                <div class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">SKU</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $product->sku }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Category</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $product->category->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Brand</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $product->brand ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Price</dt>
                        <dd class="mt-1">
                            @if($product->sale_price)
                                <span class="text-red-600 font-semibold text-lg">${{ number_format($product->sale_price, 2) }}</span>
                                <span class="text-gray-400 line-through ml-2">${{ number_format($product->price, 2) }}</span>
                            @else
                                <span class="font-semibold text-lg">${{ number_format($product->price, 2) }}</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Stock</dt>
                        <dd class="mt-1">
                            <span class="{{ $product->stock_quantity > 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ $product->stock_quantity }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            @if($product->status)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Featured</dt>
                        <dd class="mt-1">
                            @if($product->featured)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Yes</span>
                            @else
                                <span class="text-sm text-gray-500">No</span>
                            @endif
                        </dd>
                    </div>
                </div>
            </div>

            @if($product->meta_title || $product->meta_description)
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">SEO</h2>
                    <div class="space-y-4">
                        @if($product->meta_title)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Meta Title</dt>
                                <dd class="text-sm text-gray-900 mt-1">{{ $product->meta_title }}</dd>
                            </div>
                        @endif
                        @if($product->meta_description)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Meta Description</dt>
                                <dd class="text-sm text-gray-900 mt-1">{{ $product->meta_description }}</dd>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">System Information</h2>
                <div class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $product->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $product->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
