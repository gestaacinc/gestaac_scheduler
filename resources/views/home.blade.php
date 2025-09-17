<x-layouts.app :title="'Home — '.config('app.name')">
  <section class="grid md:grid-cols-2 gap-8 items-center">
    <div>
      <h1 class="text-3xl md:text-4xl font-bold mb-4">Training & Assessment Scheduling</h1>
      <p class="text-gray-600 mb-6">
        Browse TESDA qualifications, view schedules, reserve a slot, and upload proof of payment for manual verification.
      </p>
      <div class="flex gap-3">
        <a href="{{ url('/courses') }}" class="px-4 py-2 rounded-md bg-sky-600 text-white hover:bg-sky-700">View Courses</a>
        <a href="{{ url('/schedules') }}" class="px-4 py-2 rounded-md bg-gray-200 hover:bg-gray-300">View Schedules</a>
      </div>
    </div>
    <div class="rounded-xl border bg-white p-6 shadow-sm">
      <h2 class="font-semibold mb-3">Environment Check</h2>
      <ul class="space-y-1 text-sm text-gray-700">
        <li>PHP: {{ PHP_VERSION }}</li>
        <li>App Env: {{ app()->environment() }}</li>
        <li>Timezone: {{ config('app.timezone') }}</li>
        <li>URL: {{ config('app.url') }}</li>
      </ul>
    </div>
  </section>
</x-layouts.app>
