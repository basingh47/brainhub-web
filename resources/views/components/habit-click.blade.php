{{-- A button that changes one day of a habit. Today: empty → ✓ → ✗ → empty. Yesterday is never empty: ✓ ↔ ✗ --}}
@props(['habit', 'day', 'state', 'today'])
@php
    $isEmptyNext = $state === 'done'
        ? ! $habit->isPlannedOn($day) // after an edit: the day is not planned any more, so no ✗
        : $state === 'missed' && $day->eq($today);
@endphp
<form action="{{ route($isEmptyNext ? 'habits.ticks.destroy' : 'habits.ticks.store', [$habit, $day->toDateString()]) }}" method="POST">
    @csrf
    @method($isEmptyNext ? 'DELETE' : 'PUT')
    <button type="submit" name="is_done" value="{{ $state === 'done' ? 0 : 1 }}"
        {{ $attributes->class('cursor-pointer transition hover:opacity-80 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-habits') }}>{{ $slot }}</button>
</form>
