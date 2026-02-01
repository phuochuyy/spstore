@extends('layouts.app')

@section('title', 'Products List')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-4">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Products</h1>
            <p class="text-sm text-gray-600 mt-1">List of all products in the system</p>
        </div>
        @auth
            @if(auth()->user()->canManageProducts())
                <a href="{{ route('products.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Add Product
                </a>
            @endif
        @endauth
    </div>

    <div class="bg-white p-4 rounded shadow mb-6">
        <form method="GET" action="{{ route('products.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, SKU..." class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                <select name="category_id" class="w-full border rounded px-3 py-2">
                    <option value="">All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full border rounded px-3 py-2">
                    <option value="">All</option>
                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Active</option>
                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Image</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Product Name</th>
                    @auth
                        @if(auth()->user()->isManagerOrAbove())
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">SKU</th>
                            <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Stock</th>
                        @endif
                    @endauth
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Category</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Price</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            @if($product->images->first())
                                <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                            @else
                                <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $product->name }}" class="w-12 h-12 object-cover rounded">
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-900">{{ $product->name }}</td>
                        @auth
                            @if(auth()->user()->isManagerOrAbove())
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $product->sku }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $product->stock_quantity }}</td>
                            @endif
                        @endauth
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-sm">
                            @if($product->sale_price)
                                <span class="text-red-600 font-semibold">${{ number_format($product->sale_price, 2) }}</span>
                                <span class="text-gray-400 line-through text-xs ml-1">${{ number_format($product->price, 2) }}</span>
                            @else
                                <span class="font-semibold">${{ number_format($product->price, 2) }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($product->status)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">Active</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Inactive</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                            @auth
                                @if(auth()->user()->canManageProducts())
                                    <a href="{{ route('products.edit', $product) }}" class="text-blue-600 hover:text-blue-900 mr-3">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                    </form>
                                @endif
                            @endauth
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">No products found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
