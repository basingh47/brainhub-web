<x-layout title="Day count">
    {{-- 1. Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-400">{{ $today }}</p>
            <h1 class="font-display text-3xl font-bold tracking-tight">Day count</h1>
        </div>
        <a href="{{ route('day-count.index', ['add' => 1]) }}"
            class="rounded-xl bg-brand-day-count px-5 py-3 font-medium text-brand-ink transition hover:bg-brand-day-count/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-day-count">+ New date</a>
    </div>

    {{-- 2. Today --}}
    @foreach ($todayDates as $dayCount)
        <section class="mt-6 flex items-center justify-between gap-4 rounded-2xl bg-linear-to-r from-amber-400 to-orange-500 p-6 text-brand-ink">
            <div class="min-w-0">
                <p class="text-sm font-medium">Today 🎉</p>
                <h2 class="font-display text-2xl font-bold break-words">{{ $dayCount->emoji }} {{ $dayCount->name }}</h2>
                @if ($dayCount->repeats_yearly)
                    <p class="text-sm">🔁 every year</p>
                @endif
            </div>
            <div class="flex shrink-0 gap-2 text-sm font-medium max-sm:flex-col">
                <a href="{{ route('day-count.index', ['edit' => $dayCount->id]) }}" aria-label="Edit: {{ $dayCount->name }}"
                    class="rounded-lg bg-white/40 px-3 py-1.5 text-center hover:bg-white/60">Edit</a>
                <button type="button" popovertarget="delete-{{ $dayCount->id }}" aria-label="Delete: {{ $dayCount->name }}"
                    class="cursor-pointer rounded-lg bg-white/40 px-3 py-1.5 hover:bg-white/60">Delete</button>
            </div>

            <x-delete-popup :id="$dayCount->id" title="Delete this date?" :text="$dayCount->emoji.' '.$dayCount->name" :action="route('day-count.destroy', $dayCount)" />
        </section>
    @endforeach

    {{-- 3. Coming up --}}
    <h2 class="mt-8 font-display text-xl font-bold">Coming up</h2>
    <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($comingUp as $dayCount)
            @include('day-count.card')
        @empty
            <p class="text-slate-600 dark:text-slate-400">No dates coming up. Click "+ New date" to add one.</p>
        @endforelse
    </div>

    {{-- 4. Days since --}}
    @if (count($daysSince))
        <h2 class="mt-8 font-display text-xl font-bold">Days since</h2>
        <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($daysSince as $dayCount)
                @include('day-count.card')
            @endforeach
        </div>
    @endif

    {{-- 5. Passed: click the title to open or close --}}
    @if (count($passed))
        <details class="mt-8">
            <summary class="cursor-pointer text-sm font-semibold text-slate-600 dark:text-slate-400">Passed ({{ count($passed) }})</summary>
            <div class="mt-3 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($passed as $dayCount)
                    @include('day-count.card')
                @endforeach
            </div>
        </details>
    @endif

    {{-- 6. The add / edit window --}}
    @if ($showForm)
        @include('day-count.form')
    @endif
</x-layout>
