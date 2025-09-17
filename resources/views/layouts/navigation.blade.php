<nav class="bg-white border-b border-gray-200">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex h-16 items-center justify-between">
      <div class="flex items-center gap-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold text-gray-900">
          {{ config('app.name') }}
        </a>
        <div class="hidden sm:flex gap-6">
          <a href="{{ url('/courses') }}" class="text-gray-700 hover:text-sky-700">Courses</a>
          <a href="{{ url('/schedules') }}" class="text-gray-700 hover:text-sky-700">Schedules</a>
        </div>
      </div>

      <div class="flex items-center gap-4">
        @auth
          <a href="{{ route('dashboard') }}" class="text-gray-700 hover:text-sky-700">My Dashboard</a>
          @role('ADMIN|FINANCE_REVIEWER|REGISTRAR')
            <a href="{{ route('admin.index') }}" class="text-gray-700 hover:text-sky-700">Admin</a>
          @endrole
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="px-3 py-1.5 rounded-md bg-gray-200 hover:bg-gray-300">Sign out</button>
          </form>
        @else
          <a href="{{ route('login') }}" class="px-3 py-1.5 rounded-md bg-sky-600 text-white hover:bg-sky-700">Sign in</a>
        @endauth
      </div>
    </div>
  </div>
</nav>
