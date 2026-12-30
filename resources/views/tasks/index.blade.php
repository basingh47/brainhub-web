<x-layout title="Tasks">
    <div class="mx-auto max-w-2xl">

        {{-- 1. Header --}}
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-sm text-slate-600 dark:text-slate-400">{{ $today }}</p>
                <h1 class="font-display text-3xl font-bold tracking-tight">My tasks</h1>
            </div>
            <p class="text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-brand-task dark:text-indigo-300">{{ $openTasks->count() }} left</span> {{ $doneTasks->count() }} done</p>
        </div>

        {{-- 2. Progress bar, only today: 2 of 5 done = 40% --}}
        <div class="mt-4 h-1.5 overflow-hidden rounded-full bg-indigo-100 dark:bg-indigo-950" aria-hidden="true">
            <div class="h-full rounded-full bg-brand-task dark:bg-indigo-400" style="width: {{ $progress }}%"></div>
        </div>

        {{-- 3. Add form --}}
        <form action="{{ route('tasks.store') }}" method="POST" class="mt-6 flex gap-3">
            @csrf
            <input name="title" type="text" maxlength="255" required autocomplete="off" placeholder="Add a task…" value="{{ $editing ? '' : old('title') }}" aria-label="New task"
                class="h-12 min-w-0 flex-1 rounded-xl border border-slate-300 bg-white px-4 focus:border-brand-task focus:outline-none focus:ring-2 focus:ring-brand-task/30 dark:border-slate-600 dark:bg-slate-800">
            <button type="submit"
                class="h-12 cursor-pointer rounded-xl bg-brand-task px-6 font-medium text-white transition hover:bg-brand-task/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-task">Add</button>
        </form>
        {{-- While editing, the error shows in the edit window --}}
        @if ($errors->has('title') && ! $editing)
            <p class="mt-1 text-sm text-brand-health dark:text-rose-400">{{ $errors->first('title') }}</p>
        @endif

        {{-- 4. Open tasks --}}
        @if($openTasks->isNotEmpty())
        <ul class="mt-6 space-y-2">
            @foreach($openTasks as $task)
            <li class="group flex min-h-14 items-center gap-3 rounded-xl border px-4 py-3 border-slate-200 bg-white hover:border-indigo-300 dark:border-slate-700 dark:bg-slate-800 dark:hover:border-indigo-400">
                <form action="{{ route('tasks.update', $task) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="is_done" value="1">
                    <button type="submit" aria-label="Mark as done: {{ $task->title }}"
                        class="size-5 shrink-0 cursor-pointer rounded-md border-2 border-indigo-300 hover:border-brand-task focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-task dark:border-indigo-400"></button>
                </form>
                <span class="min-w-0 flex-1 break-words">{{ $task->title }}</span>
                {{-- Shows on mouse-over, always on touch screens --}}
                <div class="flex shrink-0 gap-2 text-sm font-medium max-sm:flex-col pointer-fine:not-group-hover:not-focus-within:opacity-0">
                    <a href="{{ route('tasks.index', ['edit' => $task->id]) }}" aria-label="Edit: {{ $task->title }}"
                        class="rounded-lg bg-slate-100 px-2 py-1 text-center focus-visible:outline-2 focus-visible:outline-brand-task dark:bg-slate-700">Edit</a>
                    <button type="button" popovertarget="delete-{{ $task->id }}" aria-label="Delete: {{ $task->title }}"
                        class="cursor-pointer rounded-lg bg-rose-50 px-2 py-1 text-brand-health focus-visible:outline-2 focus-visible:outline-brand-health dark:bg-rose-400/10 dark:text-rose-400">Delete</button>
                </div>
                @include('tasks.delete')
            </li>
            @endforeach
        </ul>
        @endif

        {{-- Nothing open, and nothing completed today --}}
        @if($openTasks->isEmpty() && $doneTasks->isEmpty())
        <div class="py-16 text-center">
            <h2 class="font-display text-xl font-bold">Nothing to do yet</h2>
            <p class="mt-2 text-slate-600 dark:text-slate-400">Add a task above.<br>Small steps make a big day.</p>
        </div>
        @endif


        {{-- 5. Tasks completed today: click the title to open or close --}}
        <details open class="mt-8">
            <summary class="cursor-pointer text-sm font-semibold text-slate-600 dark:text-slate-400">Completed today ({{ $doneTasks->count() }})</summary>
            @if($doneTasks->isNotEmpty())
            <ul class="mt-3 space-y-2">
                @foreach($doneTasks as $task)
                <li class="group flex min-h-14 items-center gap-3 rounded-xl border px-4 py-3 border-slate-200 bg-white/60 dark:border-slate-800 dark:bg-slate-800/50">
                    <form action="{{ route('tasks.update', $task) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="is_done" value="0">
                        <button type="submit" aria-label="Mark as not done: {{ $task->title }}"
                            class="flex size-5 shrink-0 cursor-pointer items-center justify-center rounded-md bg-brand-task text-xs font-bold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-task dark:bg-indigo-500">✓</button>
                    </form>
                    <span class="min-w-0 flex-1 break-words text-slate-500 line-through dark:text-slate-400">{{ $task->title }}</span>
                    {{-- Shows on mouse-over, always on touch screens --}}
                    <div class="flex shrink-0 gap-2 text-sm font-medium max-sm:flex-col pointer-fine:not-group-hover:not-focus-within:opacity-0">
                        <a href="{{ route('tasks.index', ['edit' => $task->id]) }}" aria-label="Edit: {{ $task->title }}"
                            class="rounded-lg bg-slate-100 px-2 py-1 text-center focus-visible:outline-2 focus-visible:outline-brand-task dark:bg-slate-700">Edit</a>
                        <button type="button" popovertarget="delete-{{ $task->id }}" aria-label="Delete: {{ $task->title }}"
                            class="cursor-pointer rounded-lg bg-rose-50 px-2 py-1 text-brand-health focus-visible:outline-2 focus-visible:outline-brand-health dark:bg-rose-400/10 dark:text-rose-400">Delete</button>
                    </div>
                    @include('tasks.delete')
                </li>
                @endforeach
            </ul>
            @endif
        </details>
    </div>

    {{-- 6. The edit window --}}
    @if ($editing)
        @include('tasks.form')
    @endif
</x-layout>
