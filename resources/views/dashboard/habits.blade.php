{{-- Habits card "Today's habits": click one to change it. Needs: $habitSheet (this week) --}}
@php
    $todayHabits = $habitSheet->todayRows();
    $doneHabits = $habitSheet->doneTodayCount();
    $todayDate = $habitSheet->week->today->toDateString();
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
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-emerald-700 dark:text-emerald-400">{{ $todayHabits->where('boxes.'.$todayDate, 'open')->count() }} left</span> · {{ $doneHabits }} done</p>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-emerald-100 dark:bg-emerald-950" aria-hidden="true">
            <div class="h-full rounded-full bg-brand-habits" style="width: {{ round($doneHabits / $todayHabits->count() * 100) }}%"></div>
        </div>

        @error('date')
            <p role="alert" class="mt-3 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
        @enderror
        @if ($habitSheet->allDoneToday())
            <p class="mt-4 font-medium">All done 🎉</p>
        @endif

        <ul class="mt-4 space-y-1">
            @foreach ($todayHabits as $row)
                @php
                    $state = $row['boxes'][$todayDate];
                    $stateText = ['done' => 'done', 'missed' => 'not done'][$state] ?? 'not done yet';
                @endphp
                <li>
                    <x-habit-click :habit="$row['habit']" :day="$habitSheet->week->today" :$state :today="$habitSheet->week->today"
                        class="flex w-full items-center gap-3 rounded-lg py-2 text-left">
                        <span @class(['flex size-6 shrink-0 items-center justify-center rounded-md text-sm font-bold', match ($state) {
                            'done' => 'bg-brand-habits text-white',
                            'missed' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
                            default => 'border-2 border-brand-habits',
                        }]) aria-hidden="true">{{ ['done' => '✓', 'missed' => '✗'][$state] ?? '' }}</span>
                        <span @class(['min-w-0 flex-1 break-words', 'text-slate-500 line-through dark:text-slate-400' => $state === 'done'])>{{ $row['habit']->name }}</span>
                        <span class="sr-only">{{ $stateText }}</span>
                    </x-habit-click>
                </li>
            @endforeach
        </ul>
    @endif
</section>
