<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name', 'SPStore'))</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --amazon-dark: #131921;
            --amazon-dark-hover: #232f3e;
            --amazon-orange: #febd69;
            --amazon-orange-dark: #f08804;
            --amazon-yellow: #ffd814;
            --amazon-yellow-hover: #f7ca00;
            --amazon-bg: #eaeded;
        }
    </style>
</head>
<body class="min-h-screen" style="background-color: var(--amazon-bg);">
    {{-- Amazon-style: Top dark bar --}}
    <header class="sticky top-0 z-50">
        <div class="bg-[#131921] text-white">
            <div class="container mx-auto px-3 md:px-4">
                <div class="flex items-center justify-between gap-2 h-10 md:h-12 text-sm">
                    <a href="{{ route('home') }}" class="flex items-center gap-1 shrink-0 md:hidden">
                        <span class="font-bold text-lg text-white">SPStore</span>
                    </a>
                    <div class="hidden md:flex items-center gap-4 text-gray-300">
                        <a href="{{ route('products.index') }}" class="hover:text-white transition">Products</a>
                        <a href="{{ route('categories.index') }}" class="hover:text-white transition">Categories</a>
                    </div>
                    <div class="flex items-center gap-2 md:gap-4 ml-auto">
                        @auth
                            <a href="{{ route('products.index') }}" class="hidden sm:inline text-xs md:text-sm hover:text-white transition truncate max-w-[140px]">{{ auth()->user()->name }}</a>
                            @if(auth()->user()->isStaffOrAbove())
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="text-xs md:text-sm hover:text-white transition">Admin</a>
                                @endif
                                <a href="{{ route('staff.dashboard') }}" class="text-xs md:text-sm hover:text-white transition">Dashboard</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="text-xs md:text-sm hover:text-white transition">Sign In</a>
                            <a href="{{ route('register') }}" class="text-xs md:text-sm hover:text-white transition">Register</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        {{-- Main nav: logo + search + cart (Amazon style) --}}
        <div class="bg-[#232f3e] md:bg-[#131921] px-3 md:px-4 py-2">
            <div class="container mx-auto flex flex-col md:flex-row md:items-center gap-3 md:gap-4">
                {{-- Logo --}}
                <a href="{{ route('home') }}" class="flex items-center shrink-0 order-1 md:order-1">
                    <span class="text-xl md:text-2xl font-bold text-white">
                        <span class="text-[#febd69]">SP</span>Store
                    </span>
                </a>

                {{-- Search bar (center on desktop) --}}
                <form action="{{ route('products.index') }}" method="GET" class="flex-1 w-full order-3 md:order-2 flex max-w-2xl mx-auto md:mx-4">
                    <div class="flex w-full rounded overflow-hidden">
                        <select name="category_id" class="hidden md:block w-28 bg-gray-100 text-gray-700 text-sm border-r border-gray-300 px-2 py-2.5 focus:outline-none">
                            <option value="">All</option>
                            @php
                                $navCategories = \App\Models\Category::where('status', true)->whereNull('parent_id')->orderBy('sort_order')->limit(8)->get();
                            @endphp
                            @foreach($navCategories as $c)
                                <option value="{{ $c->id }}" {{ request('category_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search SPStore" class="flex-1 px-3 py-2.5 text-sm bg-white text-gray-900 placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-[#febd69]">
                        <button type="submit" class="bg-[#febd69] hover:bg-[#f3a847] text-[#131921] px-4 py-2.5 flex items-center gap-1 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <span class="hidden sm:inline text-sm font-medium">Search</span>
                        </button>
                    </div>
                </form>

                {{-- Cart + Account --}}
                <div class="flex items-center gap-2 md:gap-4 order-2 md:order-3 shrink-0">
                    @auth
                        <div class="relative group" id="user-menu-wrapper">
                            <button type="button" onclick="document.getElementById('user-menu-wrapper').classList.toggle('open');" onblur="setTimeout(function(){ document.getElementById('user-menu-wrapper').classList.remove('open'); }, 150)" class="flex items-center gap-1.5 text-white hover:text-[#febd69] transition text-sm">
                                <span class="hidden sm:inline text-left">
                                    <span class="block text-xs text-gray-300">Hello,</span>
                                    <span class="block font-semibold text-sm truncate max-w-[100px]">{{ auth()->user()->name }}</span>
                                </span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                            </button>
                            <div class="absolute right-0 mt-1 w-52 py-1 bg-white rounded shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible group-[.open]:opacity-100 group-[.open]:visible transition-all duration-150 text-gray-900 z-50" role="menu">
                                <div class="px-3 py-2 border-b border-gray-100">
                                    <p class="text-sm font-semibold truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</p>
                                    @if(auth()->user()->isAdmin())
                                        <span class="inline-block mt-1 text-xs bg-red-100 text-red-700 px-1.5 py-0.5 rounded">Admin</span>
                                    @elseif(auth()->user()->isManager())
                                        <span class="inline-block mt-1 text-xs bg-purple-100 text-purple-700 px-1.5 py-0.5 rounded">Manager</span>
                                    @elseif(auth()->user()->isStaff())
                                        <span class="inline-block mt-1 text-xs bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded">Staff</span>
                                    @endif
                                </div>
                                <a href="{{ route('profile.show') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">My Profile</a>
                                <a href="{{ route('addresses.index') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">My Addresses</a>
                                <a href="{{ route('orders.index') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">My Orders</a>
                                @if(auth()->user()->isStaffOrAbove())
                                    <a href="{{ route('staff.dashboard') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">Dashboard</a>
                                    <a href="{{ route('staff.orders.index') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">Manage Orders</a>
                                    @if(auth()->user()->isAdmin())
                                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 text-sm hover:bg-gray-100">Admin</a>
                                    @endif
                                @endif
                                <form action="{{ route('logout') }}" method="POST" class="p-1">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-3 py-2 text-sm hover:bg-red-50 text-red-600 rounded flex items-center gap-2">Sign Out</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="flex flex-col text-white hover:text-[#febd69] transition text-sm">
                            <span class="text-xs text-gray-300">Hello, sign in</span>
                            <span class="font-semibold">Account &amp; Lists</span>
                        </a>
                    @endauth

                    <a href="{{ route('cart.index') }}" class="flex items-center gap-1 text-white hover:text-[#febd69] transition relative" title="Cart">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <span class="hidden sm:inline font-bold text-[#febd69]">Cart</span>
                        @php
                            $cartCount = \App\Models\Cart::where(function($query) {
                                if(auth()->check()) { $query->where('user_id', auth()->id()); } else { $query->where('session_id', session()->getId()); }
                            })->sum('quantity');
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[1.25rem] h-5 px-1 flex items-center justify-center bg-[#f08804] text-white text-xs font-bold rounded-full">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>

        {{-- Secondary bar: departments (Amazon style) --}}
        <div class="bg-[#232f3e] text-white text-sm px-3 md:px-4 py-1.5">
            <div class="container mx-auto flex flex-wrap items-center gap-2 md:gap-4">
                <a href="{{ route('categories.index') }}" class="flex items-center gap-1 font-semibold hover:text-[#febd69] transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M3 5a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V5zM3 10a1 1 0 011-1h6a1 1 0 011 1v4a1 1 0 01-1 1H4a1 1 0 01-1-1v-4z"/></svg>
                    All Departments
                </a>
                <a href="{{ route('products.index') }}" class="hover:text-[#febd69] transition">Products</a>
                <a href="{{ route('products.index', ['featured' => 1]) }}" class="hover:text-[#febd69] transition">Featured</a>
            </div>
        </div>
    </header>

    <main class="container mx-auto px-3 md:px-4 py-4">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded mb-4 text-sm">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('error') }}
            </div>
        @endif
        @if(session('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4 text-sm">
                {{ session('info') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                <ul class="list-disc list-inside">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
