<x-layout title="Today">
    <p class="text-sm text-slate-600 dark:text-slate-400">{{ $today }}</p>
    <h1 class="font-display text-3xl font-bold tracking-tight">{{ $greeting }}, {{ auth()->user()->name }}</h1>

    {{-- One file per card, named after its feature. A new feature adds its own card here --}}
    <div class="mt-8 grid items-start gap-6 lg:grid-cols-3">
        @include('dashboard.tasks')
        @include('dashboard.habits')
        @include('dashboard.day-count')
    </div>
</x-layout>
