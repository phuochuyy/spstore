@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {{-- Shipping address --}}
            <div class="bg-white border border-gray-200 rounded-lg p-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Shipping Address</h2>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                @if($addresses->isNotEmpty())
                    <label class="flex items-center gap-2 mb-4">
                        <input type="checkbox" name="use_saved_address" value="1" class="rounded border-gray-300" onchange="toggleAddressForm(this)">
                        <span class="text-sm font-medium">Use saved address</span>
                    </label>
                    <div id="saved-address-select" class="hidden mb-4">
                        <select name="address_id" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @foreach($addresses as $addr)
                                <option value="{{ $addr->id }}">{{ $addr->full_name }} – {{ $addr->address_line_1 }}, {{ $addr->city }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div id="address-form">
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">First name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', auth()->user()->name) }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Last name</label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address line 1</label>
                        <input type="text" name="address_line_1" value="{{ old('address_line_1') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        @error('address_line_1')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Address line 2</label>
                        <input type="text" name="address_line_2" value="{{ old('address_line_2') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    </div>
                    <div class="grid grid-cols-2 gap-3 mb-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">City</label>
                            <input type="text" name="city" value="{{ old('city') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">State</label>
                            <input type="text" name="state" value="{{ old('state') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Postal code</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('postal_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                            <input type="text" name="country" value="{{ old('country', 'Vietnam') }}" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                            @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order summary --}}
            <div class="space-y-6">
                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <h2 class="text-lg font-bold text-gray-900 mb-4">Order Summary</h2>
                    <ul class="space-y-3 mb-4">
                        @foreach($cartItems as $item)
                            <li class="flex gap-3 text-sm">
                                @if($item->product->images->first())
                                    <img src="{{ asset('storage/' . $item->product->images->first()->image_path) }}" alt="" class="w-12 h-12 object-cover rounded" onerror="this.src='{{ asset('images/placeholder.svg') }}'">
                                @else
                                    <img src="{{ asset('images/placeholder.svg') }}" alt="" class="w-12 h-12 object-cover rounded">
                                @endif
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-gray-900 truncate">{{ $item->product->name }}</p>
                                    <p class="text-gray-500">Qty: {{ $item->quantity }} × ${{ number_format($item->product->current_price, 2) }}</p>
                                </div>
                                <span class="font-semibold">${{ number_format($item->product->current_price * $item->quantity, 2) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <p class="text-sm text-gray-600 border-t border-gray-100 pt-3">Subtotal: <span class="font-semibold">${{ number_format($subtotal, 2) }}</span></p>
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Shipping method</label>
                    <select name="shipping_method_id" required class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                        @foreach($shippingMethods as $sm)
                            <option value="{{ $sm->id }}" {{ old('shipping_method_id') == $sm->id ? 'selected' : '' }}>
                                {{ $sm->name }} – ${{ number_format($sm->cost, 2) }}@if($sm->estimated_days) ({{ $sm->estimated_days }} days)@endif
                            </option>
                        @endforeach
                    </select>
                    @error('shipping_method_id')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Coupon code (optional)</label>
                    <input type="text" name="coupon_code" value="{{ old('coupon_code') }}" placeholder="Enter code" class="w-full border border-gray-300 rounded px-3 py-2 text-sm">
                    @error('coupon_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="bg-white border border-gray-200 rounded-lg p-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Order notes (optional)</label>
                    <textarea name="notes" rows="2" class="w-full border border-gray-300 rounded px-3 py-2 text-sm" placeholder="Special instructions...">{{ old('notes') }}</textarea>
                </div>
            </div>
        </div>

        <div class="flex justify-end">
            <button type="submit" class="bg-[#ffd814] hover:bg-[#f7ca00] border border-[#fcd200] text-[#131921] px-8 py-3 rounded font-semibold text-sm shadow-sm transition">
                Place Order
            </button>
        </div>
    </form>
</div>

<script>
function toggleAddressForm(checkbox) {
    const form = document.getElementById('address-form');
    const select = document.getElementById('saved-address-select');
    if (checkbox.checked) {
        form.classList.add('hidden');
        select.classList.remove('hidden');
        select.querySelector('select').setAttribute('required', 'required');
        form.querySelectorAll('input, select').forEach(el => { el.removeAttribute('required'); });
    } else {
        form.classList.remove('hidden');
        select.classList.add('hidden');
        select.querySelector('select').removeAttribute('required');
    }
}
@if($addresses->isNotEmpty() && old('use_saved_address'))
document.querySelector('input[name="use_saved_address"]').checked = true;
toggleAddressForm(document.querySelector('input[name="use_saved_address"]'));
@endif
</script>
@endsection
