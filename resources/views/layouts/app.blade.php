<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title', 'MVP Auth')</title>
  <!-- Vite dev/build will include our Tailwind css -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="min-h-screen">
    <nav class="bg-white shadow">
      <div class="max-w-6xl mx-auto px-4 py-3 flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="font-bold">MVP Auth</a>

        <div class="space-x-2">
          @if(session('user_id'))
            <span class="text-sm mr-2">Hi, {{ session('user_name') }}</span>
            <form method="POST" action="{{ route('logout') }}" class="inline">
              @csrf
              <button class="px-3 py-1 bg-gray-800 text-white rounded text-sm">Logout</button>
            </form>
          @else
            <a href="{{ route('login') }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">Login</a>
            <a href="{{ route('register') }}" class="px-3 py-1 bg-green-600 text-white rounded text-sm">Register</a>
          @endif
        </div>
      </div>
    </nav>

    <main class="max-w-4xl mx-auto p-6">
      @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-800 p-3 rounded mb-4">
          <ul class="list-disc pl-5">
            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
          </ul>
        </div>
      @endif

      @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-800 p-3 rounded mb-4">
          {{ session('success') }}
        </div>
      @endif

      @yield('content')
    </main>
  </div>
</body>
</html>
