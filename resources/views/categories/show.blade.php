@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $category->name }}</h1>
            <p class="text-sm text-gray-600 mt-1">Category Details</p>
        </div>
        <div class="flex gap-3">
            @auth
                @if(auth()->user()->canManageCategories())
                    <a href="{{ route('categories.edit', $category) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                        Edit
                    </a>
                @endif
            @endauth
            <a href="{{ route('categories.index') }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded hover:bg-gray-300">
                Back
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Description</h2>
                <p class="text-gray-700 whitespace-pre-line">{{ $category->description ?: 'No description available' }}</p>
            </div>

            @if($category->products->count() > 0)
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Products ({{ $category->products->count() }})</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach($category->products->take(6) as $product)
                            <div class="border rounded p-3">
                                <div class="flex items-center gap-3">
                                    @if($product->images->first())
                                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                    @else
                                        <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $product->name }}" class="w-16 h-16 object-cover rounded">
                                    @endif
                                    <div class="flex-1">
                                        <a href="{{ route('products.show', $product) }}" class="font-medium text-gray-900 hover:text-blue-600">
                                            {{ $product->name }}
                                        </a>
                                        @auth
                                        @if(auth()->user()->isManagerOrAbove())
                                            <p class="text-sm text-gray-600">SKU: {{ $product->sku }}</p>
                                        @endif
                                    @endauth
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($category->products->count() > 6)
                        <div class="mt-4 text-center">
                            <a href="{{ route('products.index', ['category_id' => $category->id]) }}" class="text-blue-600 hover:text-blue-900">
                                View all {{ $category->products->count() }} products →
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-6">
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Basic Information</h2>
                <div class="space-y-4">
                    <div>
                            <dt class="text-sm font-medium text-gray-500 mb-2">Image</dt>
                            <dd>
                                @if($category->image)
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-48 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                @else
                                    <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $category->name }}" class="w-full h-48 object-cover rounded">
                                @endif
                            </dd>
                        </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Slug</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $category->slug }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Parent Category</dt>
                        <dd class="text-sm text-gray-900 mt-1">
                            @if($category->parent)
                                <a href="{{ route('categories.show', $category->parent) }}" class="text-blue-600 hover:text-blue-900">
                                    {{ $category->parent->name }}
                                </a>
                            @else
                                <span class="text-gray-500">Root Category</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Subcategories</dt>
                        <dd class="text-sm text-gray-900 mt-1">
                            @if($category->children->count() > 0)
                                <div class="space-y-1">
                                    @foreach($category->children as $child)
                                        <a href="{{ route('categories.show', $child) }}" class="block text-blue-600 hover:text-blue-900">
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-gray-500">None</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Products Count</dt>
                        <dd class="text-sm text-gray-900 mt-1 font-semibold">{{ $category->products->count() }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            @if($category->status)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Inactive</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Sort Order</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $category->sort_order }}</dd>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">System Information</h2>
                <div class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Created At</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $category->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Last Updated</dt>
                        <dd class="text-sm text-gray-900 mt-1">{{ $category->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
