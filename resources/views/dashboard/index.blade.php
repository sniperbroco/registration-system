@extends('layouts.app')
@section('title','Dashboard')

@section('content')
<div class="flex justify-between items-center mb-4">
  <h2 class="text-xl font-semibold">Dashboard</h2>
  <a href="{{ route('dashboard.create') }}" class="px-3 py-1 bg-green-600 text-white rounded">Create New</a>
</div>

<table class="w-full bg-white border">
  <thead>
    <tr class="bg-gray-100">
      <th class="p-2 border text-left">ID</th>
      <th class="p-2 border text-left">Name</th>
      <th class="p-2 border text-left">Email</th>
      <th class="p-2 border">Actions</th>
    </tr>
  </thead>
  <tbody>
    @foreach($users as $u)
      <tr>
        <td class="p-2 border">{{ $u['id'] }}</td>
        <td class="p-2 border">{{ $u['name'] }}</td>
        <td class="p-2 border">{{ $u['email'] }}</td>
        <td class="p-2 border text-center">
          <a href="{{ route('dashboard.edit', $u['id']) }}" class="px-2 py-1 bg-yellow-500 text-white rounded text-sm">Edit</a>
          <form method="POST" action="{{ route('dashboard.destroy', $u['id']) }}" class="inline" onsubmit="return confirm('Delete this record?');">
            @csrf
            <button class="px-2 py-1 bg-red-600 text-white rounded text-sm">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
