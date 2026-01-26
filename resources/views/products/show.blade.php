@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="px-4 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900">{{ $product->name }}</h1>
            <p class="mt-2 text-sm text-gray-700">Chi tiết sản phẩm</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('products.edit', $product) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                Chỉnh sửa
            </a>
            <a href="{{ route('products.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                Quay lại
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main Info -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Images -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Hình ảnh</h2>
                @if($product->images->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                        @foreach($product->images as $image)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-48 object-cover rounded-lg">
                                @if($image->is_primary)
                                    <span class="absolute top-2 left-2 bg-green-500 text-white text-xs px-2 py-1 rounded">Hình chính</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-12 bg-gray-50 rounded-lg">
                        <p class="text-gray-500">Chưa có hình ảnh</p>
                    </div>
                @endif
            </div>

            <!-- Description -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Mô tả</h2>
                <div class="prose max-w-none">
                    <p class="text-gray-700 whitespace-pre-line">{{ $product->description ?: 'Chưa có mô tả' }}</p>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Basic Info -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Thông tin cơ bản</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">SKU</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->sku }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Danh mục</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->category->name ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Thương hiệu</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->brand ?: '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Giá</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            @if($product->sale_price)
                                <span class="text-red-600 font-semibold text-lg">{{ number_format($product->sale_price) }}đ</span>
                                <span class="text-gray-400 line-through ml-2">{{ number_format($product->price) }}đ</span>
                            @else
                                <span class="font-semibold text-lg">{{ number_format($product->price) }}đ</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Tồn kho</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span class="{{ $product->stock_quantity > 0 ? 'text-green-600' : 'text-red-600' }} font-semibold">
                                {{ $product->stock_quantity }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Trạng thái</dt>
                        <dd class="mt-1">
                            @if($product->status)
                                <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800">Hoạt động</span>
                            @else
                                <span class="inline-flex rounded-full bg-red-100 px-2 text-xs font-semibold leading-5 text-red-800">Tạm dừng</span>
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Nổi bật</dt>
                        <dd class="mt-1">
                            @if($product->featured)
                                <span class="inline-flex rounded-full bg-yellow-100 px-2 text-xs font-semibold leading-5 text-yellow-800">Có</span>
                            @else
                                <span class="text-sm text-gray-500">Không</span>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- SEO Info -->
            @if($product->meta_title || $product->meta_description)
                <div class="bg-white shadow rounded-lg p-6">
                    <h2 class="text-lg font-medium text-gray-900 mb-4">SEO</h2>
                    <dl class="space-y-4">
                        @if($product->meta_title)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Meta Title</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $product->meta_title }}</dd>
                            </div>
                        @endif
                        @if($product->meta_description)
                            <div>
                                <dt class="text-sm font-medium text-gray-500">Meta Description</dt>
                                <dd class="mt-1 text-sm text-gray-900">{{ $product->meta_description }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            @endif

            <!-- Timestamps -->
            <div class="bg-white shadow rounded-lg p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Thông tin hệ thống</h2>
                <dl class="space-y-4">
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Ngày tạo</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->created_at->format('d/m/Y H:i') }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500">Cập nhật lần cuối</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $product->updated_at->format('d/m/Y H:i') }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection
