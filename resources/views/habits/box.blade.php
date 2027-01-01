{{-- One box of the sheet. Needs: $habit, $day, $state (done, open, missed, future or off), $week, $sheet --}}
@php
    $texts = ['done' => 'done', 'open' => 'not done yet', 'missed' => $day->eq($week->today) ? 'not done' : 'missed', 'future' => 'still to come', 'off' => 'not planned'];
    $label = $habit->name.', '.$day->format('l j F').': '.$texts[$state];
    $look = 'flex size-10 items-center justify-center rounded-xl text-lg font-bold '.[
        'done' => 'bg-brand-habits text-white',
        'open' => 'border-2 border-brand-habits bg-white dark:bg-slate-900',
        'missed' => 'bg-rose-100 text-rose-700 dark:bg-rose-500/20 dark:text-rose-300',
        'future' => 'border-2 border-dashed border-slate-200 dark:border-slate-600',
        'off' => 'text-slate-400',
    ][$state];
    $sign = ['done' => '✓', 'missed' => '✗', 'off' => '–'][$state] ?? '';
@endphp

{{-- Only today and yesterday can be clicked --}}
@if ($sheet->canChange($habit, $day, $state))
    <x-habit-click :$habit :$day :$state :today="$week->today" :aria-label="$label" :class="$look">{{ $sign }}</x-habit-click>
@else
    <span role="img" aria-label="{{ $label }}" @class([$look, 'opacity-60' => $day->lt($week->today)])>{{ $sign }}</span>
@endif
