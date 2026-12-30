{{-- The "are you sure?" popup: opens from a Delete button with popovertarget, no JavaScript. Needs: $task --}}
<div id="delete-{{ $task->id }}" popover role="dialog" aria-labelledby="delete-title-{{ $task->id }}"
    class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-6 text-brand-ink shadow-xl backdrop:bg-black/50 dark:bg-slate-800 dark:text-white">
    <h2 id="delete-title-{{ $task->id }}" class="font-display text-xl font-bold">Delete this task?</h2>
    <p class="mt-2 break-words text-slate-600 dark:text-slate-400">{{ $task->title }}</p>

    <form action="{{ route('tasks.destroy', $task) }}" method="POST" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <button type="button" popovertarget="delete-{{ $task->id }}" popovertargetaction="hide"
            class="cursor-pointer rounded-lg px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cancel</button>
        <button type="submit" class="cursor-pointer rounded-lg bg-brand-health px-5 py-2 text-sm font-medium text-white hover:bg-brand-health/90">Delete</button>
    </form>
</div>
