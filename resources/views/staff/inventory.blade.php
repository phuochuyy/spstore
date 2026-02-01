@extends('layouts.app')

@section('title', 'Inventory Management')

@section('content')
<div class="mb-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">Inventory Management</h1>
            <p class="text-sm text-gray-600 mt-1">Update product stock levels</p>
        </div>
        <a href="{{ route('staff.dashboard') }}" class="bg-gray-200 text-gray-900 px-4 py-2 rounded hover:bg-gray-300">
            Back to Dashboard
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white p-4 rounded shadow mb-6">
        <form method="GET" action="{{ route('staff.inventory') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Name, SKU..." class="w-full border rounded px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Stock Status</label>
                <select name="stock" class="w-full border rounded px-3 py-2">
                    <option value="">All</option>
                    <option value="low" {{ request('stock') === 'low' ? 'selected' : '' }}>Low Stock (&lt; 10)</option>
                    <option value="out" {{ request('stock') === 'out' ? 'selected' : '' }}>Out of Stock</option>
                    <option value="in" {{ request('stock') === 'in' ? 'selected' : '' }}>In Stock</option>
                </select>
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
            <div class="flex items-end">
                <button type="submit" class="w-full bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                    Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Products Table -->
    <div class="bg-white rounded shadow overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Product</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">SKU</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Category</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Current Stock</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-900">Update Stock</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center">
                                @if($product->images->first())
                                    <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded mr-3" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                @else
                                    <img src="{{ asset('images/placeholder.svg') }}" alt="{{ $product->name }}" class="w-10 h-10 object-cover rounded mr-3">
                                @endif
                                <span class="text-sm font-medium text-gray-900">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->sku }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if($product->stock_quantity <= 0)
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs font-semibold">Out of Stock</span>
                            @elseif($product->stock_quantity < 10)
                                <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs font-semibold">Low: {{ $product->stock_quantity }}</span>
                            @else
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs font-semibold">{{ $product->stock_quantity }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <form action="{{ route('staff.inventory.update', $product) }}" method="POST" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <input type="number" name="stock_quantity" value="{{ $product->stock_quantity }}" min="0" class="w-20 border rounded px-2 py-1 text-sm">
                                <button type="submit" class="bg-blue-600 text-white px-3 py-1 rounded text-sm hover:bg-blue-700">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">No products found</td>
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
