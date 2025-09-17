{{-- Enables <x-layouts.app> usage --}}
@include('layouts.app', ['slot' => $slot, 'title' => $title ?? null])
