{{-- Habits card "Today's habits", only to read. Needs: $habitSheet (this week) --}}
@php
    $todayHabits = $habitSheet->todayRows();
    $doneHabits = $habitSheet->doneTodayCount();
@endphp
<section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">
    <div class="flex items-center justify-between gap-4">
        <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-habits" aria-hidden="true"></span>Today's habits</h2>
        <a href="{{ route('habits.index') }}" aria-label="See all habits" class="shrink-0 text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400">See all →</a>
    </div>

    @if ($habitSheet->rows->isEmpty())
        <p class="mt-4 text-slate-600 dark:text-slate-400">No habits yet. <a href="{{ route('habits.manage', ['add' => 1]) }}" class="font-medium text-emerald-700 hover:underline dark:text-emerald-400">Add a habit</a></p>
    @elseif ($todayHabits->isEmpty())
        <p class="mt-4 text-slate-600 dark:text-slate-400">No habits planned today.</p>
    @else
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-emerald-700 dark:text-emerald-400">{{ $todayHabits->count() - $doneHabits }} left</span> · {{ $doneHabits }} done</p>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950" aria-hidden="true">
            <div class="h-full rounded-full bg-brand-habits" style="width: {{ round($doneHabits / $todayHabits->count() * 100) }}%"></div>
        </div>

        @if ($habitSheet->allDoneToday())
            <p class="mt-4 font-medium">All done 🎉</p>
        @else
            <ul class="mt-4 space-y-1">
                @foreach ($todayHabits as $row)
                    @php($isDone = $row['boxes'][$habitSheet->week->today->toDateString()] === 'done')
                    <li class="flex items-center gap-3 py-2">
                        <span @class(['flex size-5 shrink-0 items-center justify-center rounded-md text-xs font-bold', $isDone ? 'bg-brand-habits text-white' : 'border-2 border-brand-habits']) aria-hidden="true">{{ $isDone ? '✓' : '' }}</span>
                        <span @class(['min-w-0 flex-1 break-words', 'text-slate-500 line-through dark:text-slate-400' => $isDone])>{{ $row['habit']->name }}</span>
                        @if ($isDone)
                            <span class="sr-only">done</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</section>
