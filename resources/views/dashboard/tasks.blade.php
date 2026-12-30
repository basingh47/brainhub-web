{{-- Tasks card "Today's tasks", only to read: a click on a task opens the Tasks page. Needs: $openTasks, $doneCount, $progress --}}
<section class="min-w-0 rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2 dark:border-slate-700 dark:bg-slate-800">
    <div class="flex items-center justify-between gap-4">
        <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-task dark:bg-indigo-400" aria-hidden="true"></span>Today's tasks</h2>
        <a href="{{ route('tasks.index') }}" aria-label="See all tasks" class="shrink-0 text-sm font-medium text-brand-task hover:underline dark:text-indigo-300">See all →</a>
    </div>

    @if ($openTasks->isEmpty() && $doneCount === 0)
        <p class="mt-4 text-slate-600 dark:text-slate-400">Nothing to do yet. <a href="{{ route('tasks.index') }}" class="font-medium text-brand-task hover:underline dark:text-indigo-300">Add a task</a></p>
    @else
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400"><span class="font-semibold text-brand-task dark:text-indigo-300">{{ $openTasks->count() }} left</span> · {{ $doneCount }} done</p>
        <div class="mt-2 h-1.5 overflow-hidden rounded-full bg-indigo-100 dark:bg-indigo-950" aria-hidden="true">
            <div class="h-full rounded-full bg-brand-task dark:bg-indigo-400" style="width: {{ $progress }}%"></div>
        </div>

        @if ($openTasks->isEmpty())
            <p class="mt-4 font-medium">All done 🎉</p>
        @else
            <ul class="mt-4 space-y-1">
                @foreach ($openTasks->take(3) as $task)
                    <li>
                        <a href="{{ route('tasks.index') }}" class="-mx-2 flex items-center gap-3 rounded-lg px-2 py-2 hover:bg-slate-50 focus-visible:outline-2 focus-visible:outline-brand-task dark:hover:bg-slate-700/50">
                            <span class="size-5 shrink-0 rounded-md border-2 border-indigo-300 dark:border-indigo-400" aria-hidden="true"></span>
                            <span class="min-w-0 flex-1 break-words">{{ $task->title }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    @endif
</section>
