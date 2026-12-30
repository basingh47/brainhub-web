@props(['title'])

{{-- A window over the page, for add and edit forms: <x-window title="Edit task"> form </x-window> --}}
<div class="fixed inset-0 z-10 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
    <div role="dialog" aria-labelledby="form-title" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-slate-800">
        <h2 id="form-title" class="font-display text-xl font-bold">{{ $title }}</h2>

        {{ $slot }}
    </div>
</div>
