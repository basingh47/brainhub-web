{{-- Day count card "Coming up": the next 3 dates, only to read. Needs: $comingUp --}}
<section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">
    <div class="flex items-center justify-between gap-4">
        <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-day-count" aria-hidden="true"></span>Coming up</h2>
        <a href="{{ route('day-count.index') }}" aria-label="See all dates" class="shrink-0 text-sm font-medium text-amber-700 hover:underline dark:text-amber-400">See all →</a>
    </div>

    @if ($comingUp->isEmpty())
        <p class="mt-4 text-slate-600 dark:text-slate-400">No dates coming up. <a href="{{ route('day-count.index', ['add' => 1]) }}" class="font-medium text-amber-700 hover:underline dark:text-amber-400">Add a date</a></p>
    @else
        <ul class="mt-4 space-y-4">
            @foreach ($comingUp as $dayCount)
                <li class="flex items-center gap-3">
                    <span class="text-xl" aria-hidden="true">{{ $dayCount->emoji ?? '📅' }}</span>
                    <span class="min-w-0 flex-1 break-words">{{ $dayCount->name }}</span>
                    @if ($dayCount->days === 0)
                        <span class="shrink-0 rounded-full bg-amber-100 px-2.5 py-0.5 text-sm font-medium text-amber-800 dark:bg-amber-400/10 dark:text-amber-400">Today</span>
                    @else
                        <span class="shrink-0 font-display font-bold">{{ $dayCount->days }} {{ Str::plural('day', $dayCount->days) }}</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
</section>
