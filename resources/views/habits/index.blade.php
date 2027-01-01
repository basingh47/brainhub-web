<x-layout title="Habits">
    {{-- 1. Header --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-400">{{ $today }}</p>
            <h1 class="font-display text-3xl font-bold tracking-tight">Habits</h1>
        </div>
        <a href="{{ route('habits.manage') }}"
            class="rounded-xl border border-slate-300 bg-white px-5 py-3 font-medium transition hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-habits dark:border-slate-600 dark:bg-slate-800 dark:hover:bg-slate-700">Manage habits</a>
    </div>

    @php
        $hasOlderWeek = $sheet->hasOlderWeek();
        $arrow = 'flex size-10 items-center justify-center rounded-lg border text-lg';
        $arrowOn = $arrow.' border-slate-300 bg-white hover:bg-slate-100 focus-visible:outline-2 focus-visible:outline-brand-habits dark:border-slate-600 dark:bg-slate-800 dark:hover:bg-slate-700';
        $arrowOff = $arrow.' border-slate-200 text-slate-300 dark:border-slate-700 dark:text-slate-600';
        // The same columns for the day row and every habit. On a phone the name stands above its 7 boxes
        $columns = 'grid grid-cols-7 items-center gap-1 sm:grid-cols-[minmax(0,1fr)_repeat(7,3rem)_3rem] lg:grid-cols-[minmax(0,1fr)_repeat(7,4rem)_4rem]';
    @endphp

    {{-- 2. Week bar. Not for a new user, who has no weeks yet --}}
    @if ($sheet->rows->isNotEmpty() || $hasOlderWeek || ! $week->isCurrent())
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2">
                @if ($hasOlderWeek)
                    <a href="{{ route('habits.index', ['week' => $week->monday->subWeek()->toDateString()]) }}" aria-label="Week before" class="{{ $arrowOn }}">‹</a>
                @else
                    <span class="{{ $arrowOff }}" aria-hidden="true">‹</span>
                @endif

                <h2 class="px-1 font-display text-lg font-bold">{{ $week->monday->format($week->monday->isSameMonth($week->sunday) ? 'j' : 'j M') }} – {{ $week->sunday->format('j M') }}</h2>

                @if ($week->isCurrent())
                    <span class="{{ $arrowOff }}" aria-hidden="true">›</span>
                @else
                    <a href="{{ route('habits.index', ['week' => $week->monday->addWeek()->toDateString()]) }}" aria-label="Next week" class="{{ $arrowOn }}">›</a>
                    <a href="{{ route('habits.index') }}" class="px-2 text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400">This week</a>
                @endif
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-emerald-700 dark:text-emerald-400">{{ $sheet->done }} of {{ $sheet->planned }}</span> done</p>
        </div>
        <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950" aria-hidden="true">
            <div class="h-full rounded-full bg-brand-habits" style="width: {{ $sheet->planned ? round($sheet->done / $sheet->planned * 100) : 0 }}%"></div>
        </div>
    @endif

    {{-- 3. Messages --}}
    @error('date')
        <p role="alert" class="mt-4 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
    @enderror
    @if (! $week->isCurrent())
        <p class="mt-4 rounded-lg bg-slate-100 px-4 py-2.5 text-sm text-slate-600 dark:bg-slate-800 dark:text-slate-300">🔒 This week is over. {{ $week->isOpen($week->sunday) ? 'Only Sunday can still be changed, until tonight.' : 'You can look at it, but not change it.' }}</p>
    @elseif ($sheet->allDoneToday())
        <p class="mt-4 font-medium">All done today 🎉</p>
    @endif

    {{-- 4. The sheet --}}
    @if ($sheet->rows->isNotEmpty())
        <section class="mt-5 rounded-2xl border border-slate-200 bg-white p-3 sm:px-6 sm:py-4 dark:border-slate-700 dark:bg-slate-800">
            <div class="{{ $columns }} border-b border-slate-200 pb-3 text-center dark:border-slate-700">
                <span class="max-sm:hidden"></span>
                @foreach ($week->days() as $day)
                    <div @class(['rounded-lg py-1', $day->eq($week->today) ? 'bg-emerald-700 text-white' : 'text-slate-600 dark:text-slate-400'])>
                        <p class="text-xs font-medium">{{ $day->format('D') }}</p>
                        <p class="font-display font-bold">{{ $day->format('j') }}</p>
                    </div>
                @endforeach
                <span class="text-xs font-medium text-slate-600 max-sm:hidden dark:text-slate-400">Result</span>
            </div>

            @foreach ($sheet->rows as $row)
                @php($result = $row['planned'] ? $row['done'].'/'.$row['planned'] : '–')
                <div class="{{ $columns }} border-b border-slate-100 py-3 last:border-0 dark:border-slate-700">
                    <h3 class="col-span-7 flex justify-between gap-3 pb-1 font-medium sm:col-span-1 sm:pb-0">
                        <span class="min-w-0 break-words">{{ $row['habit']->name }}</span>
                        <span class="font-display text-sm font-bold text-slate-600 sm:hidden dark:text-slate-300">{{ $result }}</span>
                    </h3>
                    @foreach ($week->days() as $day)
                        <div class="flex justify-center">
                            @include('habits.box', ['habit' => $row['habit'], 'state' => $row['boxes'][$day->toDateString()]])
                        </div>
                    @endforeach
                    <p class="text-center font-display font-bold text-slate-600 max-sm:hidden dark:text-slate-300">{{ $result }}</p>
                </div>
            @endforeach
        </section>

        <p class="mt-4 flex flex-wrap gap-x-5 gap-y-1 text-sm text-slate-600 dark:text-slate-400">
            <span><b class="text-emerald-700 dark:text-emerald-400">✓</b> done</span>
            <span><b class="text-rose-700 dark:text-rose-300">✗</b> missed</span>
            <span>– not planned</span>
            @if ($week->isCurrent())
                <span>Click today or yesterday to change it. Older days are locked.</span>
            @endif
        </p>
    @elseif ($week->isCurrent())
        <section class="mt-6 rounded-2xl border border-slate-200 bg-white p-8 text-center dark:border-slate-700 dark:bg-slate-800">
            <h2 class="font-display text-xl font-bold">No habits yet</h2>
            <p class="mt-2 text-slate-600 dark:text-slate-400">Add the things you want to do every week, then tick them here.</p>
            <a href="{{ route('habits.manage', ['add' => 1]) }}"
                class="mt-5 inline-block rounded-xl bg-emerald-700 px-5 py-3 font-medium text-white transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-habits">Add a habit</a>
        </section>
    @else
        <p class="mt-6 text-slate-600 dark:text-slate-400">No habits in this week.</p>
    @endif
</x-layout>
