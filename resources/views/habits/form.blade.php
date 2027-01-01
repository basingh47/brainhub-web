{{-- The add / edit window. Needs: $editing (the habit to edit, or null to add) --}}
@php
    // After an error, old() keeps what was chosen. No day chosen sends nothing, so it needs its own check
    $chosen = session()->hasOldInput() ? (array) old('days', []) : ($editing->days ?? range(1, 7));
    $names = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
@endphp

<x-window :title="$editing ? 'Edit habit' : 'New habit'">
    {{-- Edit saves with habits.update, new saves with habits.store --}}
    <form action="{{ $editing ? route('habits.update', $editing) : route('habits.store') }}" method="POST" class="mt-5 space-y-5">
        @csrf
        @if ($editing)
            @method('PATCH')
        @endif

        <div>
            <label for="name" class="block text-sm font-medium">Name</label>
            <input id="name" name="name" type="text" maxlength="255" required autofocus autocomplete="off" placeholder="Morning walk" value="{{ old('name', $editing?->name) }}"
                class="mt-2 h-11 w-full rounded-lg border border-slate-300 bg-transparent px-3 focus:border-brand-habits focus:outline-none focus:ring-2 focus:ring-brand-habits/30 dark:border-slate-600">
            @error('name')
                <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
            @enderror
        </div>

        <fieldset>
            <legend class="text-sm font-medium">Days</legend>
            <div class="mt-2 grid grid-cols-7 gap-1.5 text-center text-sm font-medium">
                @foreach ($names as $index => $name)
                    <label class="cursor-pointer rounded-lg border border-slate-300 py-2.5 has-checked:border-emerald-700 has-checked:bg-emerald-700 has-checked:text-white has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-brand-habits dark:border-slate-600">
                        <input type="checkbox" name="days[]" value="{{ $index + 1 }}" class="sr-only" @checked(in_array($index + 1, $chosen))>
                        {{ $name }}
                    </label>
                @endforeach
            </div>
            @if ($errors->has('days') || $errors->has('days.*'))
                <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $errors->first('days') ?: $errors->first('days.*') }}</p>
            @endif
        </fieldset>

        @if ($editing)
            <p class="text-sm text-slate-600 dark:text-slate-400">New days count from today. Days that are over stay the same.</p>
        @endif

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('habits.manage') }}" class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cancel</a>
            <button type="submit" class="cursor-pointer rounded-lg bg-emerald-700 px-5 py-2 text-sm font-medium text-white hover:bg-emerald-800">Save</button>
        </div>
    </form>
</x-window>
