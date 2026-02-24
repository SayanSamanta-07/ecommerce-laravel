@extends('layouts.app')

@section('content')

<div class="bg-white rounded shadow p-6 grid md:grid-cols-2 gap-6">

    <img src="{{ $product->image_url }}" class="w-full rounded">

    <div>
        <h1 class="text-2xl font-bold">{{ $product->name }}</h1>

        <p class="text-gray-600 mt-4">
            {{ $product->description }}
        </p>

        <p class="text-green-600 text-2xl font-bold mt-6">
            ${{ $product->price }}
        </p>

        <form method="POST" action="{{ route('cart.add') }}" class="mt-6">
            @csrf
            <input type="hidden" name="product_id" value="{{ $product->id }}">

            <input type="number" name="quantity" value="1" min="1"
                   class="border rounded px-2 py-1 w-20">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 ml-3">
                Add to Cart
            </button>
        </form>
    </div>

</div>

@endsection