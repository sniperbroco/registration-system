@extends('layouts.app')
@section('title','Create User')

@section('content')
<div class="max-w-md bg-white p-6 rounded shadow">
  <h1 class="text-xl font-semibold mb-4">Create User</h1>

  <form method="POST" action="{{ route('dashboard.store') }}">
    @csrf
    <label class="block mb-2 text-sm">Name</label>
    <input name="name" value="{{ old('name') }}" required class="w-full p-2 border rounded mb-3" />

    <label class="block mb-2 text-sm">Email</label>
    <input name="email" type="email" value="{{ old('email') }}" required class="w-full p-2 border rounded mb-3" />

    <label class="block mb-2 text-sm">Password</label>
    <input name="password" type="password" minlength="8" required class="w-full p-2 border rounded mb-4" />

    <label class="block mb-2 text-sm">Confirm Password</label>
    <input name="password_confirmation" type="password" minlength="8" required class="w-full p-2 border rounded mb-4" />

    <button class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
  </form>
</div>
@endsection
