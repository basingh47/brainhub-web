{{-- The add / edit window. Needs: $editing (the date to edit, or null to add) --}}
@php
    $input = 'mt-2 h-11 w-full rounded-lg border border-slate-300 bg-transparent px-3 focus:border-brand-day-count focus:outline-none focus:ring-2 focus:ring-brand-day-count/30 dark:border-slate-600';
    // After an error, old() keeps what was typed. An unticked box sends nothing, so repeat needs its own check
    $type = old('type', $editing->type ?? 'left');
    $format = old('format', $editing->format ?? 'days');
    $repeats = session()->hasOldInput() ? old('repeats_yearly') : $editing?->repeats_yearly;
@endphp

<div class="fixed inset-0 z-10 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
    <div role="dialog" aria-labelledby="form-title" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-slate-800">
        <h2 id="form-title" class="font-display text-xl font-bold">{{ $editing ? 'Edit date' : 'New date' }}</h2>

        {{-- Edit saves with day-count.update, new saves with day-count.store --}}
        <form action="{{ $editing ? route('day-count.update', $editing) : route('day-count.store') }}" method="POST" class="group mt-5 space-y-5">
            @csrf
            @if ($editing)
                @method('PATCH')
            @endif

            <fieldset class="grid grid-cols-2 gap-1 rounded-lg bg-slate-100 p-1 text-center text-sm font-medium dark:bg-slate-700">
                <legend class="sr-only">Type</legend>
                @foreach (['left' => 'Days left', 'since' => 'Days since'] as $value => $label)
                    <label class="cursor-pointer rounded-md py-2 has-checked:bg-white has-checked:shadow-sm has-focus-visible:outline-2 has-focus-visible:outline-brand-day-count dark:has-checked:bg-slate-900">
                        <input type="radio" name="type" value="{{ $value }}" class="sr-only" @checked($type === $value)>
                        {{ $label }}
                    </label>
                @endforeach
            </fieldset>

            <div>
                <label for="name" class="block text-sm font-medium">Name</label>
                <input id="name" name="name" type="text" maxlength="255" required autofocus autocomplete="off" value="{{ old('name', $editing?->name) }}" class="{{ $input }}">
                @error('name')
                    <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label for="emoji" class="block text-sm font-medium">Emoji</label>
                    <input id="emoji" name="emoji" type="text" maxlength="32" autocomplete="off" placeholder="🎂" value="{{ old('emoji', $editing?->emoji) }}" class="{{ $input }}">
                    @error('emoji')
                        <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="date" class="block text-sm font-medium">Date</label>
                    <input id="date" name="date" type="date" required value="{{ old('date', $editing?->date->format('Y-m-d')) }}" class="{{ $input }}">
                    @error('date')
                        <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="format" class="block text-sm font-medium">Show as</label>
                <select id="format" name="format" class="{{ $input }}">
                    @foreach (['days' => 'Days', 'weeks' => 'Weeks and days', 'months' => 'Months and days', 'years' => 'Years, months and days'] as $value => $label)
                        <option value="{{ $value }}" class="dark:bg-slate-800" @selected($format === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('format')
                    <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            {{-- Hidden when "Days since" is chosen --}}
            <label class="flex items-center gap-2 text-sm group-has-[[value=since]:checked]:hidden">
                <input type="checkbox" name="repeats_yearly" value="1" class="size-4 accent-brand-day-count" @checked($repeats)>
                Repeat every year
            </label>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('day-count.index') }}" class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cancel</a>
                <button type="submit" class="cursor-pointer rounded-lg bg-brand-day-count px-5 py-2 text-sm font-medium text-brand-ink hover:bg-brand-day-count/90">Save</button>
            </div>
        </form>
    </div>
</div>
