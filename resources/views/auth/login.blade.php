@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded shadow">
  <h1 class="text-2xl font-semibold mb-4">Login</h1>

  <form method="POST" action="{{ route('login.post') }}" novalidate>
    @csrf

    <label class="block mb-2 text-sm">Email</label>
    <input name="email" type="email" value="{{ old('email') }}" required class="w-full p-2 border rounded mb-3" />

    <label class="block mb-2 text-sm">Password</label>
    <input name="password" type="password" required class="w-full p-2 border rounded mb-4" />

    <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded">Login</button>
  </form>
</div>
@endsection
