<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Log in · BrainHub</title>
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-white font-sans text-slate-900 antialiased dark:scheme-dark dark:bg-slate-900 dark:text-slate-100">
        <div class="grid min-h-screen lg:grid-cols-2">
            <x-brand-panel />

            <main class="flex items-center justify-center px-6 py-12">
                <div class="w-full max-w-sm">
                    <a href="/" class="mb-10 flex items-center gap-3 lg:hidden">
                        <img src="/images/brand/logo-mark.svg" alt="" class="size-10 dark:hidden">
                        <img src="/images/brand/logo-mark-dark.svg" alt="" class="hidden size-10 dark:block">
                        <span class="font-display text-xl font-bold text-brand-ink dark:text-white">BrainHub</span>
                    </a>

                    <h1 class="font-display text-3xl font-bold tracking-tight">Welcome back</h1>
                    <p class="mt-2 text-slate-600 dark:text-slate-400">Log in to continue to your day.</p>

                    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-sm font-medium">Email</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}"
                                required autofocus autocomplete="username"
                                class="mt-2 h-11 w-full rounded-lg border border-slate-300 bg-transparent px-3 focus:border-brand-task focus:outline-none focus:ring-2 focus:ring-brand-task/30 dark:border-slate-700">
                            @error('email')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium">Password</label>
                            <input id="password" name="password" type="password"
                                required autocomplete="current-password"
                                class="mt-2 h-11 w-full rounded-lg border border-slate-300 bg-transparent px-3 focus:border-brand-task focus:outline-none focus:ring-2 focus:ring-brand-task/30 dark:border-slate-700">
                            @error('password')
                                <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <label class="flex items-center gap-2 text-sm">
                            <input type="checkbox" name="remember" value="1" class="size-4 accent-brand-task">
                            Remember me
                        </label>

                        <button type="submit"
                            class="h-11 w-full cursor-pointer rounded-lg bg-brand-task px-4 font-medium text-white transition hover:bg-brand-task/90 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-task">
                            Log in
                        </button>
                    </form>
                </div>
            </main>
        </div>
    </body>
</html>
