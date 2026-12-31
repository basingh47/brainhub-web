@props(['title', 'nav' => true])

{{-- The frame of every page: <x-layout title="..."> content </x-layout>. Use :nav="false" to hide the top bar.
     Every page has the same width, so do not set another one. Start with the date (text-sm), then the title (h1, text-3xl) --}}
@php
    // 'route' => null means the page does not exist yet: shown as "Soon", not clickable
    $links = [
        ['label' => 'Today', 'route' => 'dashboard'],
        ['label' => 'Tasks', 'route' => 'tasks.index'],
        ['label' => 'Habits', 'route' => 'habits.index'],
        ['label' => 'Day count', 'route' => 'day-count.index'],
    ];
@endphp
<!DOCTYPE html>
{{-- overflow-y-scroll: always a scrollbar, so short and long pages do not jump --}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark:scheme-dark', 'overflow-y-scroll' => $nav])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="BrainHub: daily tasks, habits, health and finance in one place.">
        <meta name="theme-color" content="#1E1B4B">

        <title>{{ $title }} · BrainHub</title>

        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/site.webmanifest">

        {{-- Set light or dark before the page is drawn, so it never flashes the wrong colour --}}
        <script>
            window.applyTheme = () => {
                let choice = 'auto';
                try { choice = localStorage.getItem('theme') ?? 'auto'; } catch {}

                const systemIsDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                const isDark = choice === 'dark' || (choice === 'auto' && systemIsDark);

                document.documentElement.dataset.theme = isDark ? 'dark' : 'light';

                return choice;
            };

            window.applyTheme();
        </script>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased dark:bg-slate-900 dark:text-slate-100">
        @if ($nav)
            <header class="border-b border-slate-200 bg-white dark:border-slate-700 dark:bg-slate-800">
                <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-4 px-4 sm:px-6 lg:gap-x-8">
                    <a href="{{ route('dashboard') }}" class="flex h-16 items-center gap-2">
                        <img src="/images/brand/logo-mark.svg" alt="" class="size-8 dark:hidden">
                        <img src="/images/brand/logo-mark-dark.svg" alt="" class="hidden size-8 dark:block">
                        <span class="font-display text-lg font-bold text-brand-ink dark:text-white">BrainHub</span>
                    </a>

                    <nav aria-label="Main" class="order-last -mx-4 flex w-screen gap-1 overflow-x-auto px-4 pb-2 whitespace-nowrap sm:mx-0 sm:w-full sm:px-0 lg:order-none lg:w-auto lg:pb-0">
                        @foreach ($links as $link)
                            @if ($link['route'])
                                <a href="{{ route($link['route']) }}" @if (request()->routeIs($link['route'], Str::before($link['route'], '.').'.*')) aria-current="page" @endif
                                    class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 aria-[current=page]:bg-brand-task/10 aria-[current=page]:text-brand-task dark:text-slate-300 dark:hover:bg-slate-700 dark:aria-[current=page]:bg-indigo-400/15 dark:aria-[current=page]:text-indigo-300">
                                    {{ $link['label'] }}
                                </a>
                            @else
                                <span class="flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-slate-500 dark:text-slate-400">
                                    {{ $link['label'] }}
                                    <span class="rounded bg-slate-100 px-1.5 py-0.5 text-xs dark:bg-slate-700">Soon</span>
                                </span>
                            @endif
                        @endforeach
                    </nav>

                    <div class="ml-auto flex items-center gap-3 sm:gap-4">
                        <x-theme-switch />
                        <span class="hidden max-w-40 truncate text-sm text-slate-600 sm:block dark:text-slate-300">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="cursor-pointer rounded-lg border border-slate-300 px-3 py-1.5 text-sm font-medium hover:bg-slate-100 dark:border-slate-600 dark:hover:bg-slate-700">Log out</button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Message after saving or deleting: ->with('success', '...') in a controller. Goes away by itself, CSS only.
                 It has no height, so the page does not move. "sticky" keeps it on screen when you scroll --}}
            @if (session('success'))
                <div class="sticky top-0 z-20 h-0 overflow-x-clip">
                    <div class="flex justify-end px-4 pt-1">
                        <div role="status" class="flex animate-toast items-center gap-2 rounded-lg bg-slate-900 py-1.5 pr-4 pl-2 text-sm font-medium text-white shadow-lg hover:[animation-play-state:paused] dark:bg-white dark:text-slate-900">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-xs font-bold text-white" aria-hidden="true">✓</span>
                            {{ session('success') }}
                        </div>
                    </div>
                </div>
            @endif

            <main class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
                {{ $slot }}
            </main>
        @else
            {{ $slot }}
        @endif
    </body>
</html>
