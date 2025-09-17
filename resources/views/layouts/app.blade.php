<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? config('app.name') }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
  <header class="bg-white shadow">
    <div class="container max-w-7xl mx-auto px-4 py-4 flex items-center justify-between">
      <a href="{{ url('/') }}" class="text-lg font-semibold">{{ config('app.name') }}</a>
      <nav class="flex items-center gap-6">
        <a href="{{ url('/courses') }}" class="hover:text-sky-700">Courses</a>
        <a href="{{ url('/schedules') }}" class="hover:text-sky-700">Schedules</a>
        <a href="#" class="px-3 py-1.5 rounded-md bg-sky-600 text-white hover:bg-sky-700">Sign In</a>
      </nav>
    </div>
  </header>

  <main class="container max-w-7xl mx-auto px-4 py-10">
    {{ $slot }}
  </main>

  <footer class="py-8 text-center text-sm text-gray-500">
    © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
  </footer>
</body>
</html>
