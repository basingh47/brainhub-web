{{-- The edit window. Needs: $editing (the task to edit) --}}
<div class="fixed inset-0 z-10 flex items-center justify-center overflow-y-auto bg-black/50 p-4">
    <div role="dialog" aria-labelledby="form-title" class="w-full max-w-md rounded-2xl bg-white p-6 shadow-xl dark:bg-slate-800">
        <h2 id="form-title" class="font-display text-xl font-bold">Edit task</h2>

        <form action="{{ route('tasks.update', $editing) }}" method="POST" class="mt-5 space-y-5">
            @csrf
            @method('PATCH')

            <div>
                <label for="title" class="block text-sm font-medium">Title</label>
                <input id="title" name="title" type="text" maxlength="255" required autofocus autocomplete="off" value="{{ old('title', $editing->title) }}"
                    class="mt-2 h-11 w-full rounded-lg border border-slate-300 bg-transparent px-3 focus:border-brand-task focus:outline-none focus:ring-2 focus:ring-brand-task/30 dark:border-slate-600">
                @error('title')
                    <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('tasks.index') }}" class="rounded-lg px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cancel</a>
                <button type="submit" class="cursor-pointer rounded-lg bg-brand-task px-5 py-2 text-sm font-medium text-white hover:bg-brand-task/90">Save</button>
            </div>
        </form>
    </div>
</div>
