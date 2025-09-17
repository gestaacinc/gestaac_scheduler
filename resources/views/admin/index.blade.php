<x-layouts.app :title="'Admin — '.config('app.name')">
  <section>
    <h1 class="text-2xl font-bold mb-4">Admin Dashboard</h1>
    <div class="grid md:grid-cols-3 gap-4">
      <div class="p-4 bg-white rounded-lg shadow border">
        <div class="text-xs text-gray-500 mb-1">KPI</div>
        <div class="text-lg font-semibold">Coming Soon</div>
      </div>
      <div class="p-4 bg-white rounded-lg shadow border">
        <div class="text-xs text-gray-500 mb-1">Pending Payments</div>
        <div class="text-lg font-semibold">0</div>
      </div>
      <div class="p-4 bg-white rounded-lg shadow border">
        <div class="text-xs text-gray-500 mb-1">Active Schedules</div>
        <div class="text-lg font-semibold">0</div>
      </div>
    </div>
  </section>
</x-layouts.app>
