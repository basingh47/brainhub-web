{{-- One box of the sheet. Needs: $habit, $day, $state (done, open, missed, future or off), $week --}}
@php
    $texts = ['done' => 'done', 'open' => 'not done yet', 'missed' => 'missed', 'future' => 'still to come', 'off' => 'not planned'];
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

{{-- Only this week, and only until today --}}
@if ($week->isCurrent() && in_array($state, ['done', 'open', 'missed']))
    <form action="{{ route($state === 'done' ? 'habits.ticks.destroy' : 'habits.ticks.store', [$habit, $day->toDateString()]) }}" method="POST">
        @csrf
        @method($state === 'done' ? 'DELETE' : 'PUT')
        <button type="submit" aria-label="{{ $label }}"
            class="{{ $look }} cursor-pointer transition hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-habits">{{ $sign }}</button>
    </form>
@else
    <span role="img" aria-label="{{ $label }}" @class([$look, 'opacity-70' => ! $week->isCurrent()])>{{ $sign }}</span>
@endif
