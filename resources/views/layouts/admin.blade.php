<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Panel</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen flex">

<aside class="w-64 bg-[#1e293b] text-white p-6 space-y-6">

    <h2 class="text-2xl font-bold">Admin</h2>

    <nav class="space-y-3">
        <a href="{{ route('admin.dashboard') }}" class="block hover:text-gray-300">Dashboard</a>
        <a href="{{ route('admin.products.index') }}" class="block hover:text-gray-300">Products</a>
        <a href="{{ route('admin.users.index') }}" class="block hover:text-gray-300">Users</a>
        <a href="{{ route('admin.orders.index') }}" class="block hover:text-gray-300">Orders</a>
    </nav>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 mt-6">
            Logout
        </button>
    </form>

</aside>

<main class="flex-1 p-8">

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
</main>

</body>
</html>