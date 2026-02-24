@extends('layouts.app')

@section('content')

<h1 class="text-2xl font-bold mb-6">Shop Products</h1>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

@foreach($products as $product)
    <div class="bg-white rounded shadow hover:shadow-lg transition">

        <img src="{{ $product->image_url }}" class="w-full h-48 object-cover rounded-t">

        <div class="p-4">
            <h2 class="text-lg font-semibold">{{ $product->name }}</h2>

            <p class="text-gray-600 text-sm line-clamp-2 mt-2">
                {{ $product->description }}
            </p>

            <p class="text-green-600 font-bold mt-3 text-lg">
                ${{ $product->price }}
            </p>

            <div class="mt-4 flex justify-between items-center">
                <a href="{{ route('shop.show', $product->id) }}"
                   class="text-sm text-indigo-600 hover:underline">
                    View
                </a>

                <form method="POST" action="{{ route('cart.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <button class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700 text-sm">
                        Add to Cart
                    </button>
                </form>
            </div>
        </div>
    </div>
@endforeach

</div>

@endsection