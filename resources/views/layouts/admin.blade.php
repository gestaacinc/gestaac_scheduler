<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false, userMenuOpen: false }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <style>[x-cloak]{display:none !important}</style>
</head>
<body class="bg-gray-100 text-gray-800 antialiased">

    {{-- Mobile overlay --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        class="fixed inset-0 z-30 bg-black/40 md:hidden"
        @click="sidebarOpen = false"
        aria-hidden="true">
    </div>

    {{-- Sidebar --}}
    <aside
        x-cloak
        class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-800 text-gray-100 transform transition-transform duration-200 -translate-x-full md:translate-x-0"
        :class="{ 'translate-x-0': sidebarOpen }"
        aria-label="Sidebar"
    >
        <div class="h-full flex flex-col">
            <div class="h-16 flex items-center gap-3 px-4 border-b border-gray-700">
                <img src="{{ asset('images/logo.png') }}" alt="Logo" class="h-9 w-9 object-contain">
                <span class="font-semibold tracking-wide">Admin Panel</span>
            </div>

            <nav class="flex-1 py-4 px-3 space-y-1">
                {{-- Dashboard --}}
                <a href="{{ route('admin.index') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->routeIs('admin.index') ? 'bg-gray-900' : '' }}">
                    <svg class="h-5 w-5 text-gray-300 group-hover:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M3 13h8V3H3v10zm0 8h8v-6H3v6zm10 0h8V11h-8v10zm0-18v6h8V3h-8z"/>
                    </svg>
                    <span>Dashboard</span>
                </a>

                {{-- Courses --}}
                <a href="{{ url('/admin/courses') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->is('admin/courses*') ? 'bg-gray-900' : '' }}">
                    <svg class="h-5 w-5 text-gray-300 group-hover:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M4 6h16v2H4V6zm0 5h16v2H4v-2zm0 5h10v2H4v-2z"/>
                    </svg>
                    <span>Courses</span>
                </a>

                {{-- Schedules --}}
                <a href="{{ url('/admin/schedules') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->is('admin/schedules*') ? 'bg-gray-900' : '' }}">
                    <svg class="h-5 w-5 text-gray-300 group-hover:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M7 2h2v2h6V2h2v2h3v18H4V4h3V2zm13 20V9H4v13h16z"/>
                    </svg>
                    <span>Schedules</span>
                </a>

                {{-- Payments --}}
                <a href="{{ url('/admin/payments') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->is('admin/payments*') ? 'bg-gray-900' : '' }}">
                    <svg class="h-5 w-5 text-gray-300 group-hover:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M21 6H3a2 2 0 00-2 2v8a2 2 0 002 2h18a2 2 0 002-2V8a2 2 0 00-2-2zm0 10H3v-6h18v6zm-5-3a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Payments</span>
                </a>

                {{-- Users --}}
                <a href="{{ url('/admin/users') }}"
                   class="group flex items-center gap-3 rounded-md px-3 py-2 text-sm hover:bg-gray-700 {{ request()->is('admin/users*') ? 'bg-gray-900' : '' }}">
                    <svg class="h-5 w-5 text-gray-300 group-hover:text-white" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm8 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zM8 13c-2.67 0-8 1.34-8 4v2h8v-2c0-1.05.53-2.05 1.41-2.9C8.96 13.35 8.5 13 8 13z"/>
                    </svg>
                    <span>Users</span>
                </a>
            </nav>

            <div class="px-4 py-3 border-t border-gray-700 text-xs text-gray-400">
                © {{ date('Y') }} {{ config('app.name') }}
            </div>
        </div>
    </aside>

    {{-- Main column --}}
    <div class="md:ml-64 min-h-screen flex flex-col">

        {{-- Header --}}
        <header class="sticky top-0 z-20 bg-white border-b">
            <div class="px-4 md:px-6 h-16 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <button
                        class="md:hidden inline-flex items-center justify-center rounded-md border px-2.5 py-2 text-gray-600 hover:bg-gray-50"
                        @click="sidebarOpen = !sidebarOpen"
                        aria-label="Toggle sidebar"
                        aria-controls="sidebar"
                        :aria-expanded="sidebarOpen.toString()"
                    >
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-gray-900">@yield('title','Dashboard')</h1>
                </div>

                <div class="relative">
                    <button
                        @click="userMenuOpen = !userMenuOpen"
                        @keydown.escape.window="userMenuOpen = false"
                        class="inline-flex items-center gap-3 rounded-md border px-3 py-1.5 bg-white hover:bg-gray-50"
                        aria-haspopup="menu"
                        :aria-expanded="userMenuOpen.toString()"
                    >
                        <div class="text-right hidden sm:block">
                            <div class="text-sm font-medium text-gray-900">{{ Auth::user()->name ?? 'User' }}</div>
                            <div class="text-xs text-gray-500">{{ Auth::user()->email ?? '' }}</div>
                        </div>
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-indigo-600 text-white">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </span>
                        <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/>
                        </svg>
                    </button>

                    <div
                        x-cloak
                        x-show="userMenuOpen"
                        x-transition
                        @click.outside="userMenuOpen = false"
                        class="absolute right-0 mt-2 w-48 rounded-md border bg-white shadow-lg z-20"
                        role="menu"
                        aria-label="User menu"
                    >
                        <div class="py-1">
                            @if (Route::has('profile.edit'))
                                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                                    Profile
                                </a>
                            @else
                                <a href="{{ route('dashboard') }}" class="block px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                                    Profile
                                </a>
                            @endif
                            <form method="POST" action="{{ route('logout') }}" role="none">
                                @csrf
                                <button class="w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-gray-50" role="menuitem">
                                    Log Out
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page content --}}
        <main class="flex-1 px-4 md:px-6 py-6">
            @yield('content')
        </main>
    </div>
</body>
</html>
