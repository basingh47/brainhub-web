{{-- Left side of the login page: brand + a small animated preview of each feature. Hidden on small screens. --}}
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
        <p class="mt-4 text-indigo-200">Plan your tasks, keep your routine and see what is coming next.</p>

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

            {{-- Routine: the ring fills up to the goals done (example: 3 of 5) --}}
            @php([$done, $goals] = [3, 5])
            <div class="rounded-2xl border border-white/10 bg-white/5 p-5 motion-safe:animate-fade-up" style="animation-delay: 150ms">
                <p class="text-sm font-medium text-indigo-200">Routine</p>
                <div class="mt-3 flex items-center gap-3">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="size-14 shrink-0 -rotate-90 text-emerald-400">
                        <circle cx="12" cy="12" r="10" class="opacity-20" />
                        <circle cx="12" cy="12" r="10" pathLength="1" stroke-dasharray="1" stroke-dashoffset="{{ 1 - $done / $goals }}"
                            class="motion-safe:animate-draw" style="--draw-to: {{ 1 - $done / $goals }}" />
                    </svg>
                    <div>
                        <p class="font-display text-xl font-bold tabular-nums">{{ $done }} of {{ $goals }}</p>
                        <p class="text-sm text-indigo-200">goals done</p>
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
