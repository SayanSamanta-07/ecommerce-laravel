@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Your Cart</h1>

@if(empty($cart))
    <p>Your cart is empty.</p>
@else

<div class="bg-white rounded shadow p-6">

    @php $grandTotal = 0; @endphp

    @foreach($cart as $id => $item)
        @php
            $subtotal = $item['price'] * $item['quantity'];
            $grandTotal += $subtotal;
        @endphp

        <div class="flex items-center justify-between border-b py-4">

            <div class="flex items-center space-x-4">
                <img src="{{ $item['image_url'] }}" class="w-20 rounded">
                <div>
                    <h2 class="font-semibold">{{ $item['name'] }}</h2>
                    <p class="text-gray-600 text-sm">
                        ${{ $item['price'] }} × {{ $item['quantity'] }}
                    </p>
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <p class="font-bold text-green-600">
                    ${{ number_format($subtotal, 2) }}
                </p>

                <form method="POST" action="{{ route('cart.remove') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $id }}">
                    <button class="text-red-600 hover:underline text-sm">
                        Remove
                    </button>
                </form>
            </div>
        </div>
    @endforeach

    <div class="flex justify-between items-center mt-6">
        <h2 class="text-xl font-bold">
            Total: ${{ number_format($grandTotal, 2) }}
        </h2>

        <div class="space-x-3">
            <form method="POST" action="{{ route('cart.clear') }}" class="inline">
                @csrf
                <button class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Clear Cart
                </button>
            </form>

            <form method="POST" action="{{ route('checkout') }}" class="inline">
                @csrf
                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                    Checkout
                </button>
            </form>
        </div>
    </div>

</div>

@endif

@endsection