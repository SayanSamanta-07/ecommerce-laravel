<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ config('app.name', 'E-Commerce') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

<nav class="bg-[#1e293b] text-white px-6 py-4 flex justify-between items-center">
    <div class="flex items-center space-x-6">
        <a href="{{ route('shop.index') }}" class="text-xl font-bold">E-Shop</a>
        <a href="{{ route('orders.index') }}" class="hover:text-gray-300">My Orders</a>
    </div>

    <div class="flex items-center space-x-6">

        {{-- Cart Icon --}}
        <a href="{{ route('cart.index') }}" class="relative">
            🛒
            @php
                $cartCount = collect(session('cart', []))->sum('quantity');
            @endphp
            @if($cartCount > 0)
                <span class="absolute -top-2 -right-3 bg-red-500 text-white text-xs px-2 py-0.5 rounded-full">
                    {{ $cartCount }}
                </span>
            @endif
        </a>

        <span>{{ auth()->user()->name }}</span>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="bg-red-500 px-3 py-1 rounded hover:bg-red-600">
                Logout
            </button>
        </form>
    </div>
</nav>

<div class="container mx-auto px-6 py-6">

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>