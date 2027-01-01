<x-layout title="Manage habits">
    {{-- 1. Header --}}
    <a href="{{ route('habits.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400">‹ Back to sheet</a>
    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-sm text-slate-600 dark:text-slate-400">{{ $today }}</p>
            <h1 class="font-display text-3xl font-bold tracking-tight">Manage habits</h1>
        </div>
        <a href="{{ route('habits.manage', ['add' => 1]) }}"
            class="rounded-xl bg-emerald-700 px-5 py-3 font-medium text-white transition hover:bg-emerald-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-habits">+ New habit</a>
    </div>

    {{-- 2. The active habits --}}
    @if ($habits->isEmpty())
        <p class="mt-6 text-slate-600 dark:text-slate-400">No habits yet. Click "+ New habit" to add one.</p>
    @else
        @error('ids')
            <p role="alert" class="mt-4 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
        @enderror

        {{-- Every ↑ and ↓ below belongs to this form, and sends all ids in the new order --}}
        <form id="order" action="{{ route('habits.order') }}" method="POST">
            @csrf
            @method('PUT')
        </form>

        <ul class="mt-6 space-y-2">
            @foreach ($habits as $habit)
                <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 rounded-xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-700 dark:bg-slate-800">
                    <div class="min-w-0 flex-1 basis-48">
                        <p class="font-medium break-words">{{ $habit->name }}</p>
                        <p class="text-sm text-slate-600 dark:text-slate-400">{{ $habit->daysText() }}</p>
                    </div>
                    <div class="flex shrink-0 gap-2 text-sm font-medium">
                        @foreach (['↑' => ['Move up', $loop->index - 1], '↓' => ['Move down', $loop->index + 1]] as $arrow => [$label, $to])
                            @php
                                // The ids with this habit and its neighbour swapped. No neighbour: nothing to do
                                $ids = $habits->modelKeys();
                                $canMove = isset($ids[$to]);
                                if ($canMove) {
                                    [$ids[$loop->parent->index], $ids[$to]] = [$ids[$to], $ids[$loop->parent->index]];
                                }
                            @endphp
                            <button type="submit" form="order" name="ids" value="{{ implode(',', $ids) }}" aria-label="{{ $label }}: {{ $habit->name }}" @disabled(! $canMove)
                                class="cursor-pointer rounded-lg bg-slate-100 px-3 py-1.5 hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-brand-habits disabled:pointer-events-none disabled:opacity-40 dark:bg-slate-700 dark:hover:bg-slate-600">{{ $arrow }}</button>
                        @endforeach
                        <a href="{{ route('habits.manage', ['edit' => $habit->id]) }}" aria-label="Edit: {{ $habit->name }}"
                            class="rounded-lg bg-slate-100 px-3 py-1.5 hover:bg-slate-200 focus-visible:outline-2 focus-visible:outline-brand-habits dark:bg-slate-700 dark:hover:bg-slate-600">Edit</a>
                        <button type="button" popovertarget="delete-{{ $habit->id }}" aria-label="Delete: {{ $habit->name }}"
                            class="cursor-pointer rounded-lg bg-rose-50 px-3 py-1.5 text-brand-health hover:bg-rose-100 focus-visible:outline-2 focus-visible:outline-brand-health dark:bg-rose-400/10 dark:text-rose-400">Delete</button>
                    </div>

                    <x-delete-popup :id="$habit->id" title="Delete this habit?" :text="$habit->name.' leaves this week\'s sheet. Old weeks keep it.'" :action="route('habits.destroy', $habit)" />
                </li>
            @endforeach
        </ul>
    @endif

    {{-- 3. The add / edit window --}}
    @if ($showForm)
        @include('habits.form')
    @endif
</x-layout>
