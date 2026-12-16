<x-layout title="Coming soon" :nav="false">
    <main class="flex min-h-screen flex-col items-center justify-center gap-8 px-6 text-center">
        <img src="/images/brand/logo-mark.svg" alt="BrainHub logo" width="128" height="128" class="size-28 sm:size-32 dark:hidden">
        <img src="/images/brand/logo-mark-dark.svg" alt="BrainHub logo" width="128" height="128" class="hidden size-28 sm:size-32 dark:block">

        <div class="flex flex-col items-center gap-3">
            <h1 class="font-display text-5xl tracking-tight sm:text-6xl">
                <span class="font-normal text-slate-700 dark:text-slate-300">Brain</span><span class="font-bold text-brand-ink dark:text-white">Hub</span>
            </h1>
            <p class="text-lg font-medium uppercase tracking-[0.3em] text-slate-500 dark:text-slate-400">Coming soon</p>
        </div>

        <ul class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 text-sm text-slate-600 dark:text-slate-400">
            <li class="flex items-center gap-2"><span class="size-2 rounded-full bg-brand-task" aria-hidden="true"></span>Daily routine</li>
            <li class="flex items-center gap-2"><span class="size-2 rounded-full bg-brand-health" aria-hidden="true"></span>Health</li>
            <li class="flex items-center gap-2"><span class="size-2 rounded-full bg-brand-money" aria-hidden="true"></span>Finance</li>
        </ul>
    </main>
</x-layout>
