@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Orders</h1>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="min-w-full">

    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Order ID</th>
            <th class="p-3 text-left">User</th>
            <th class="p-3 text-left">Total</th>
            <th class="p-3 text-left">Date</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $order)
        <tr class="border-b hover:bg-gray-50">
            <td class="p-3">#{{ $order->id }}</td>
            <td class="p-3">{{ $order->user->name }}</td>
            <td class="p-3 text-green-600 font-semibold">
                ${{ number_format($order->total_price, 2) }}
            </td>
            <td class="p-3">{{ $order->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>

</table>
</div>

@endsection