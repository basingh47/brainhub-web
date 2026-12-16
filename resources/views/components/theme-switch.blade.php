{{-- Light / Dark / Auto buttons. resources/js/app.js saves the choice. --}}
@php
    $options = [
        'light' => ['Light', 'M12 4V2m0 20v-2m8-8h2M2 12h2m13.7-5.7 1.4-1.4M4.9 19.1l1.4-1.4m11.4 0 1.4 1.4M4.9 4.9l1.4 1.4M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z'],
        'dark' => ['Dark', 'M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z'],
        'auto' => ['Same as my device', 'M4 5h16v11H4zM9 20h6m-3-4v4'],
    ];
@endphp
<div role="group" aria-label="Theme" {{ $attributes->class('flex rounded-lg bg-slate-100 p-0.5 dark:bg-slate-700') }}>
    @foreach ($options as $value => [$label, $icon])
        <button type="button" data-theme-option="{{ $value }}" aria-pressed="false" aria-label="{{ $label }}" title="{{ $label }}"
            class="cursor-pointer rounded-md p-1.5 text-slate-500 hover:text-slate-900 aria-pressed:bg-white aria-pressed:text-brand-task aria-pressed:shadow-sm dark:text-slate-400 dark:hover:text-white dark:aria-pressed:bg-slate-900 dark:aria-pressed:text-indigo-300">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="{{ $icon }}" /></svg>
        </button>
    @endforeach
</div>
