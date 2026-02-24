@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">My Orders</h1>

@if($orders->isEmpty())
    <p>No orders found.</p>
@else

@foreach($orders as $order)

<div class="bg-white rounded shadow p-6 mb-6">

    <div class="flex justify-between mb-4">
        <div>
            <p class="font-semibold">Order #{{ $order->id }}</p>
            <p class="text-sm text-gray-500">
                {{ $order->created_at->format('d M Y') }}
            </p>
        </div>

        <p class="font-bold text-green-600">
            ${{ number_format($order->total_price, 2) }}
        </p>
    </div>

    <div class="space-y-3">
        @foreach($order->items as $item)
            <div class="flex justify-between border-b pb-2">
                <span>
                    {{ $item->product->name }} × {{ $item->quantity }}
                </span>
                <span>
                    ${{ number_format($item->price * $item->quantity, 2) }}
                </span>
            </div>
        @endforeach
    </div>

</div>

@endforeach

@endif

@endsection