<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'SPStore'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow mb-6">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('products.index') }}" class="text-xl font-bold text-gray-900">SPStore</a>
                <div class="flex gap-4 items-center">
                    <a href="{{ route('categories.index') }}" class="text-gray-600 hover:text-gray-900">Categories</a>
                    <a href="{{ route('products.index') }}" class="text-gray-600 hover:text-gray-900">Products</a>
                    <a href="{{ route('cart.index') }}" class="text-gray-600 hover:text-gray-900 relative">
                        Cart
                        @php
                            $cartCount = \App\Models\Cart::where(function($query) {
                                if(auth()->check()) {
                                    $query->where('user_id', auth()->id());
                                } else {
                                    $query->where('session_id', session()->getId());
                                }
                            })->sum('quantity');
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>

                    @auth
                        {{-- Staff/Manager/Admin Dashboard Links --}}
                        @if(auth()->user()->isStaffOrAbove())
                            <span class="text-gray-300">|</span>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="text-gray-600 hover:text-gray-900">Admin</a>
                            @endif
                            <a href="{{ route('staff.dashboard') }}" class="text-gray-600 hover:text-gray-900">Dashboard</a>
                        @endif
                    @endauth

                    <span class="text-gray-300">|</span>

                    @auth
                        <span class="text-gray-600 flex items-center">
                            {{ auth()->user()->name }}
                            @if(auth()->user()->isAdmin())
                                <span class="bg-red-100 text-red-800 text-xs px-2 py-0.5 rounded-full ml-1">Admin</span>
                            @elseif(auth()->user()->isManager())
                                <span class="bg-purple-100 text-purple-800 text-xs px-2 py-0.5 rounded-full ml-1">Manager</span>
                            @elseif(auth()->user()->isStaff())
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-0.5 rounded-full ml-1">Staff</span>
                            @endif
                        </span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-gray-900">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900">Login</a>
                        <a href="{{ route('register') }}" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
