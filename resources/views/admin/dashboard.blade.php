@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    {{-- Welcome header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900">
            Welcome back, {{ Auth::user()->name }}!
        </h2>
        <p class="mt-1 text-sm text-gray-600">Here’s a quick snapshot of today’s activity.</p>
    </div>

    {{-- Stat cards --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 mb-6">
        <div class="rounded-xl bg-white border shadow-sm p-5 flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                {{-- Clock/verify icon --}}
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M12 8v5l3 3 1.5-1.5-2.5-2.5V8h-2z"/><path d="M12 2a10 10 0 100 20 10 10 0 000-20zM2 12a10 10 0 1120 0 10 10 0 01-20 0z"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-500">Pending Verifications</div>
                <div class="text-2xl font-bold text-gray-900">0</div>
            </div>
        </div>

        <div class="rounded-xl bg-white border shadow-sm p-5 flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                {{-- Check circle --}}
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M9 16.2l-3.5-3.5L4 14.2l5 5 12-12-1.5-1.5z"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-500">Confirmed Enrollments</div>
                <div class="text-2xl font-bold text-gray-900">0</div>
            </div>
        </div>

        <div class="rounded-xl bg-white border shadow-sm p-5 flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-sky-50 text-sky-600">
                {{-- Calendar --}}
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M7 2h2v2h6V2h2v2h3v18H4V4h3V2zm13 20V9H4v13h16z"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-500">Active Schedules</div>
                <div class="text-2xl font-bold text-gray-900">0</div>
            </div>
        </div>

        <div class="rounded-xl bg-white border shadow-sm p-5 flex items-center gap-4">
            <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                {{-- Users --}}
                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="currentColor"><path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 3-1.34 3-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm8 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zM8 13c-2.67 0-8 1.34-8 4v2h8v-2c0-1.05.53-2.05 1.41-2.9C8.96 13.35 8.5 13 8 13z"/></svg>
            </div>
            <div class="flex-1">
                <div class="text-sm text-gray-500">Total Students</div>
                <div class="text-2xl font-bold text-gray-900">0</div>
            </div>
        </div>
    </div>

    {{-- Chart placeholder --}}
    <div class="grid gap-6 lg:grid-cols-2 mb-6">
        <div class="rounded-xl bg-white border shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-900">Enrollments (30 days)</h3>
                <span class="text-xs text-gray-500">placeholder</span>
            </div>
            <div class="h-64 rounded-md bg-gray-50 border border-dashed flex items-center justify-center text-gray-400">
                Chart Area (coming soon)
            </div>
        </div>

        <div class="rounded-xl bg-white border shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-gray-900">Payments Overview</h3>
                <span class="text-xs text-gray-500">placeholder</span>
            </div>
            <div class="h-64 rounded-md bg-gray-50 border border-dashed flex items-center justify-center text-gray-400">
                Chart Area (coming soon)
            </div>
        </div>
    </div>

    {{-- Recent Activity placeholder --}}
    <div class="rounded-xl bg-white border shadow-sm">
        <div class="px-5 py-4 border-b">
            <h3 class="text-base font-semibold text-gray-900">Recent Activity</h3>
        </div>
        <div class="p-5 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-600">
                        <th class="py-2 pr-4">Action</th>
                        <th class="py-2 pr-4">User</th>
                        <th class="py-2 pr-4">Details</th>
                        <th class="py-2 pr-4">When</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr>
                        <td class="py-2 pr-4 text-gray-800">—</td>
                        <td class="py-2 pr-4 text-gray-800">—</td>
                        <td class="py-2 pr-4 text-gray-800">—</td>
                        <td class="py-2 pr-4 text-gray-800">—</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
