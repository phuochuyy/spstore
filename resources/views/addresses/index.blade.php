@extends('layouts.app')

@section('title', 'My Addresses')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Addresses</h1>
        <a href="{{ route('addresses.create') }}" class="bg-[#ffd814] hover:bg-[#f7ca00] text-gray-900 font-medium py-2 px-4 rounded border border-[#fcd200] transition">
            Add new address
        </a>
    </div>

    @if($addresses->isEmpty())
        <div class="bg-white border border-gray-200 rounded-lg p-12 text-center">
            <p class="text-gray-500 mb-4">You have no saved addresses.</p>
            <a href="{{ route('addresses.create') }}" class="text-[#007185] hover:text-[#c7511f] font-medium">Add your first address</a>
        </div>
    @else
        <ul class="space-y-4">
            @foreach($addresses as $address)
                <li class="bg-white border border-gray-200 rounded-lg p-6">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $address->full_name }}</p>
                            <p class="text-sm text-gray-600 mt-1">{{ $address->full_address }}</p>
                            <p class="text-sm text-gray-600">{{ $address->phone }}</p>
                            @if($address->is_default)
                                <span class="inline-block mt-2 text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">Default</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @if(!$address->is_default)
                                <form action="{{ route('addresses.set-default', $address) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-sm text-[#007185] hover:text-[#c7511f] font-medium">Set as default</button>
                                </form>
                            @endif
                            <a href="{{ route('addresses.edit', $address) }}" class="text-sm text-[#007185] hover:text-[#c7511f] font-medium">Edit</a>
                            <form action="{{ route('addresses.destroy', $address) }}" method="POST" class="inline" onsubmit="return confirm('Remove this address?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm text-red-600 hover:text-red-700 font-medium">Remove</button>
                            </form>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif

    <div class="mt-6">
        <a href="{{ route('profile.show') }}" class="text-[#007185] hover:text-[#c7511f] font-medium">← Back to profile</a>
    </div>
</div>
@endsection
