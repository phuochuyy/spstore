@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-6">My Profile</h1>

    <div class="bg-white border border-gray-200 rounded-lg p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h2>
        <form action="{{ route('profile.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#febd69]">
                @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                    class="w-full border border-gray-300 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#febd69]">
                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="bg-[#ffd814] hover:bg-[#f7ca00] text-gray-900 font-medium py-2 px-4 rounded border border-[#fcd200] transition">
                Save changes
            </button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg p-6">
        <h2 class="text-lg font-semibold text-gray-900 mb-4">Password</h2>
        <p class="text-sm text-gray-600 mb-4">Change your password to keep your account secure.</p>
        <a href="{{ route('profile.password') }}" class="inline-block bg-[#ffd814] hover:bg-[#f7ca00] text-gray-900 font-medium py-2 px-4 rounded border border-[#fcd200] transition">
            Change password
        </a>
    </div>

    <div class="mt-6">
        <a href="{{ route('addresses.index') }}" class="text-[#007185] hover:text-[#c7511f] font-medium">Manage addresses →</a>
    </div>
</div>
@endsection
