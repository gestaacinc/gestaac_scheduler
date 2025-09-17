<x-layouts.app :title="'Profile — '.config('app.name')">
  <div class="max-w-2xl mx-auto space-y-6">
    @if (session('status'))
      <div class="rounded-md bg-green-50 p-3 text-sm text-green-800 border border-green-200">
        {{ session('status') }}
      </div>
    @endif

    @if ($errors->any())
      <div class="rounded-md bg-red-50 p-3 text-sm text-red-800 border border-red-200">
        <ul class="list-disc pl-5 space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="bg-white border rounded-xl shadow-sm p-6">
      <h2 class="text-lg font-semibold mb-4">Profile Information</h2>
      <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('PATCH')

        <div>
          <label class="block text-sm font-medium text-gray-700">Name</label>
          <input type="text" name="name" value="{{ old('name', $user->name) }}"
                 class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}"
                 class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        </div>

        <div class="flex justify-end">
          <button class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2.5 text-white font-semibold hover:bg-indigo-700">
            Save changes
          </button>
        </div>
      </form>
    </div>

    <div class="bg-white border rounded-xl shadow-sm p-6">
      <h2 class="text-lg font-semibold mb-4 text-red-700">Delete Account</h2>
      <form method="POST" action="{{ route('profile.destroy') }}" class="space-y-4"
            onsubmit="return confirm('This will permanently delete your account. Continue?');">
        @csrf
        @method('DELETE')

        <div>
          <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
          <input type="password" name="password" class="mt-1 w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
        </div>

        <div class="flex justify-end">
          <button class="inline-flex items-center rounded-lg bg-red-600 px-4 py-2.5 text-white font-semibold hover:bg-red-700">
            Delete account
          </button>
        </div>
      </form>
    </div>
  </div>
</x-layouts.app>
