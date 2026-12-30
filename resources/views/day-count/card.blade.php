{{-- One date. Needs: $dayCount --}}
<article class="group rounded-2xl border border-slate-200 bg-white p-5 hover:border-brand-day-count dark:border-slate-700 dark:bg-slate-800">
    <div class="flex h-9 items-center justify-between gap-2">
        <span class="text-3xl" aria-hidden="true">{{ $dayCount->emoji ?? '📅' }}</span>

        {{-- Shows on mouse-over, always on touch screens --}}
        <div class="flex gap-2 text-sm font-medium pointer-fine:not-group-hover:not-focus-within:opacity-0">
            <a href="{{ route('day-count.index', ['edit' => $dayCount->id]) }}" aria-label="Edit: {{ $dayCount->name }}"
                class="rounded-lg bg-slate-100 px-2 py-1 dark:bg-slate-700">Edit</a>
            <button type="button" popovertarget="delete-{{ $dayCount->id }}" aria-label="Delete: {{ $dayCount->name }}"
                class="cursor-pointer rounded-lg bg-rose-50 px-2 py-1 text-brand-health dark:bg-rose-400/10 dark:text-rose-400">Delete</button>
        </div>
    </div>

    <p class="mt-3 text-slate-600 dark:text-slate-400">
        {{-- 38 days, or 1 month 7 days: depends on "Show as" --}}
        @foreach ($dayCount->countParts() as $unit => $number)
            <span class="font-display text-5xl font-bold text-brand-ink not-first:ml-2 dark:text-white">{{ $number }}</span>
            {{ Str::plural($unit, $number) }}
        @endforeach
        {{ $dayCount->days < 0 ? 'ago' : '' }}
    </p>
    <h3 class="mt-2 font-medium break-words">{{ $dayCount->name }}</h3>
    <p class="text-sm text-slate-600 dark:text-slate-400">
        {{ $dayCount->next_date->format('D, j M Y') }}{{ $dayCount->repeats_yearly ? ' · 🔁 yearly' : '' }}
    </p>

    <x-delete-popup :id="$dayCount->id" title="Delete this date?" :text="$dayCount->emoji.' '.$dayCount->name" :action="route('day-count.destroy', $dayCount)" />
</article>
