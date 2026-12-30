@props(['id', 'title', 'text', 'action'])

{{-- The "are you sure?" popup, no JavaScript. Opens from a button with popovertarget="delete-{id}".
     <x-delete-popup :id="$task->id" title="Delete this task?" :text="$task->title" :action="route('tasks.destroy', $task)" /> --}}
<div id="delete-{{ $id }}" popover role="dialog" aria-labelledby="delete-title-{{ $id }}"
    class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl bg-white p-6 text-brand-ink shadow-xl backdrop:bg-black/50 dark:bg-slate-800 dark:text-white">
    <h2 id="delete-title-{{ $id }}" class="font-display text-xl font-bold">{{ $title }}</h2>
    <p class="mt-2 break-words text-slate-600 dark:text-slate-400">{{ $text }}</p>

    <form action="{{ $action }}" method="POST" class="mt-6 flex justify-end gap-3">
        @csrf
        @method('DELETE')
        <button type="button" popovertarget="delete-{{ $id }}" popovertargetaction="hide"
            class="cursor-pointer rounded-lg px-4 py-2 text-sm font-medium hover:bg-slate-100 dark:hover:bg-slate-700">Cancel</button>
        <button type="submit" class="cursor-pointer rounded-lg bg-brand-health px-5 py-2 text-sm font-medium text-white hover:bg-brand-health/90">Delete</button>
    </form>
</div>
