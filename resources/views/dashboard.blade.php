<x-layout title="Today">
    <h1 class="font-display text-3xl font-bold tracking-tight">{{ $greeting }}, {{ auth()->user()->name }}</h1>
    <p class="mt-1 text-slate-600 dark:text-slate-400">{{ $today }}</p>

    {{-- Each card gets real data when its feature is built --}}
    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 lg:col-span-2 lg:row-span-2 dark:border-slate-700 dark:bg-slate-800">
            <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-task dark:bg-indigo-400" aria-hidden="true"></span>Today's tasks</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Your to-do list is on the <a href="{{ route('tasks.index') }}" class="font-medium text-brand-task dark:text-indigo-300">Tasks page →</a></p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">
            <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-money dark:bg-emerald-400" aria-hidden="true"></span>Routine</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">Your habits for today will show here.</p>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 dark:border-slate-700 dark:bg-slate-800">
            <h2 class="flex items-center gap-2 font-semibold"><span class="size-2.5 rounded-full bg-brand-health dark:bg-rose-400" aria-hidden="true"></span>Coming up</h2>
            <p class="mt-4 text-slate-600 dark:text-slate-400">The days left until your next dates will show here.</p>
        </section>
    </div>
</x-layout>
