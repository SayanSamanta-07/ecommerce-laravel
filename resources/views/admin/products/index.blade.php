@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Products</h1>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="min-w-full">

    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Price</th>
            <th class="p-3 text-left">Stock</th>
            <th class="p-3 text-left">Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($products as $product)
        <tr class="border-b hover:bg-gray-50">
            <td class="p-3">{{ $product->name }}</td>
            <td class="p-3">${{ $product->price }}</td>
            <td class="p-3">
                @if($product->in_stock)
                    <span class="text-green-600 font-semibold">In Stock</span>
                @else
                    <span class="text-red-600 font-semibold">Out of Stock</span>
                @endif
            </td>
            <td class="p-3">
                <form method="POST"
                      action="{{ route('admin.products.toggle', $product->id) }}">
                    @csrf
                    <button class="bg-indigo-600 text-white px-3 py-1 rounded hover:bg-indigo-700">
                        Toggle Stock
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>

</table>
</div>

@endsection