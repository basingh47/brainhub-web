<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="BrainHub: daily routine, health and finance in one place. Coming soon.">
        <meta name="theme-color" content="#1E1B4B">

        <title>BrainHub · Coming soon</title>

        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">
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
    </body>
</html>
