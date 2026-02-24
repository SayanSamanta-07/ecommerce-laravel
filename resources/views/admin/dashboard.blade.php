@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-500">Total Products</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-500">Users</h3>
        <p class="text-3xl font-bold text-green-600">{{ $totalUsers }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-500">Orders</h3>
        <p class="text-3xl font-bold text-yellow-600">{{ $totalOrders }}</p>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h3 class="text-gray-500">Revenue</h3>
        <p class="text-3xl font-bold text-purple-600">
            ${{ number_format($totalRevenue, 2) }}
        </p>
    </div>

</div>

@endsection