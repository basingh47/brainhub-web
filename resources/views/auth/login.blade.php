<x-layout title="Log in" :nav="false">
    <div class="grid min-h-screen bg-white lg:grid-cols-2 dark:bg-slate-900">
        {{-- Left: brand and a small animated preview (examples, not real data). Hidden on small screens. --}}
        <section class="relative isolate hidden overflow-hidden bg-brand-ink text-white lg:flex lg:flex-col lg:p-12 xl:p-16">
            {{-- Soft light in the corners --}}
            <div class="absolute -right-40 -top-40 -z-10 size-[36rem] rounded-full bg-brand-task/40 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-56 -left-40 -z-10 size-[32rem] rounded-full bg-brand-money/20 blur-3xl" aria-hidden="true"></div>

            <a href="/" class="flex items-center gap-3 self-start">
                <img src="/images/brand/logo-mark-dark.svg" alt="" class="size-10">
                <span class="font-display text-xl font-bold">BrainHub</span>
            </a>

            <div class="m-auto w-full max-w-lg py-10">
                <h2 class="font-display text-4xl font-bold leading-tight tracking-tight xl:text-5xl">Your day,<br>in one place.</h2>
                <p class="mt-4 text-indigo-200">Plan your tasks, keep your habits and see what is coming next.</p>

                <div class="mt-10 grid grid-cols-2 gap-4" aria-hidden="true">
                    {{-- Daily tasks: ticks draw themselves one after another --}}
                    <div class="col-span-2 rounded-2xl border border-white/10 bg-white/5 p-5 motion-safe:animate-fade-up">
                        <p class="text-sm font-medium text-indigo-200">Daily tasks</p>
                        <ul class="mt-4 space-y-3">
                            @foreach (['Morning walk' => '07:00', 'Read 10 pages' => '18:30', 'Plan tomorrow' => '21:00'] as $task => $time)
                                <li class="flex items-center gap-3">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-6 shrink-0 text-indigo-300">
                                        <rect x="3" y="3" width="18" height="18" rx="5" class="opacity-40" />
                                        <path d="M7 12l3.5 3.5L17 9" pathLength="1" stroke-dasharray="1" class="motion-safe:animate-draw" style="animation-delay: {{ $loop->index * 500 }}ms" />
                                    </svg>
                                    <span>{{ $task }}</span>
                                    <span class="ml-auto text-sm tabular-nums text-indigo-300">{{ $time }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    {{-- Habits: the ring fills up to the habits done (example: 3 of 5) --}}
                    @php([$done, $habits] = [3, 5])
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 motion-safe:animate-fade-up" style="animation-delay: 150ms">
                        <p class="text-sm font-medium text-indigo-200">Habits</p>
                        <div class="mt-3 flex items-center gap-3">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="size-14 shrink-0 -rotate-90 text-emerald-400">
                                <circle cx="12" cy="12" r="10" class="opacity-20" />
                                <circle cx="12" cy="12" r="10" pathLength="1" stroke-dasharray="1" stroke-dashoffset="{{ 1 - $done / $habits }}"
                                    class="motion-safe:animate-draw" style="--draw-to: {{ 1 - $done / $habits }}" />
                            </svg>
                            <div>
                                <p class="font-display text-xl font-bold tabular-nums">{{ $done }} of {{ $habits }}</p>
                                <p class="text-sm text-indigo-200">habits done</p>
                            </div>
                        </div>
                    </div>

                    {{-- Countdown: resources/js/app.js updates the time --}}
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-5 motion-safe:animate-fade-up" style="animation-delay: 300ms">
                        <p class="text-sm font-medium text-indigo-200">Left today</p>
                        <p data-countdown-today class="mt-5 font-display text-2xl font-bold tabular-nums xl:text-3xl">--:--:--</p>
                    </div>
                </div>
            </div>

        </section>

        {{-- Right: the login form --}}
        <main class="relative flex items-center justify-center px-6 py-12">
            <x-theme-switch class="absolute right-6 top-6" />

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
</x-layout>
