@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Users</h1>

<div class="overflow-x-auto bg-white rounded shadow">
<table class="min-w-full">

    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Name</th>
            <th class="p-3 text-left">Email</th>
            <th class="p-3 text-left">Registered</th>
        </tr>
    </thead>

    <tbody>
        @foreach($users as $user)
        <tr class="border-b hover:bg-gray-50">
            <td class="p-3">{{ $user->name }}</td>
            <td class="p-3">{{ $user->email }}</td>
            <td class="p-3">{{ $user->created_at->format('d M Y') }}</td>
        </tr>
        @endforeach
    </tbody>

</table>
</div>

@endsection