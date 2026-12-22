<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Portfolio Studio') }}</title>
    <meta name="description" content="Create a polished portfolio and share your work from one beautiful link.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:500,600,700,800&family=source-serif-4:600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="overflow-x-hidden bg-[#f4efe5] font-[Manrope] text-[#182118] antialiased">
    <div class="relative min-h-screen overflow-hidden">
        <div class="pointer-events-none absolute inset-0 opacity-[0.35]" style="background-image: radial-gradient(#6d775f 0.6px, transparent 0.6px); background-size: 18px 18px;"></div>

        <header class="relative z-20 border-b border-[#182118]/10">
            <nav class="mx-auto flex min-h-16 max-w-[1180px] items-center justify-between px-4 sm:min-h-20 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-2 text-lg font-extrabold tracking-tight text-[#182118] no-underline">
                    <span class="grid h-9 w-9 place-items-center rounded-full bg-[#182118] text-sm text-[#fffaf0]">PS</span>
                    <span>Portfolio Studio</span>
                </a>

                <div class="flex items-center gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="min-h-11 rounded-md border border-[#182118]/20 px-3 py-2 text-sm font-bold no-underline sm:px-4">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="min-h-11 hidden items-center rounded-md px-3 py-2 text-sm font-bold no-underline sm:flex">Sign in</a>
                        <a href="{{ route('register') }}" class="min-h-11 flex items-center rounded-md bg-[#182118] px-3 py-2 text-sm font-bold text-white no-underline sm:px-5">Create portfolio</a>
                    @endauth
                </div>
            </nav>
        </header>

        <main class="relative z-10">
            <section class="mx-auto grid max-w-[1180px] items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:min-h-[680px] lg:grid-cols-[1.05fr_0.95fr] lg:gap-16 lg:px-8 lg:py-20">
                <div class="relative">
                    <div class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#182118]/12 bg-[#fffaf0]/80 px-3 py-2 text-xs font-extrabold uppercase tracking-[0.14em] text-[#66705f] backdrop-blur">
                        <span class="h-2 w-2 rounded-full bg-[#df6b43]"></span>
                        Build your professional presence
                    </div>

                    <h1 class="max-w-[720px] font-[Source_Serif_4] text-[48px] leading-[0.96] tracking-[-0.02em] text-[#182118] sm:text-[68px] lg:text-[82px]">
                        Make your work impossible to overlook.
                    </h1>

                    <p class="mt-6 max-w-[590px] text-base leading-7 text-[#596258] sm:text-lg sm:leading-8">
                        One considered portfolio for your projects, skills, experience, and story. Clean, fast, and ready to share.
                    </p>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        @auth
                            <a href="{{ route('portfolio.manage') }}" class="flex min-h-13 items-center justify-center rounded-md bg-[#182118] px-6 py-3 text-sm font-extrabold text-white no-underline shadow-[0_12px_30px_rgba(24,33,24,0.16)]">
                                Manage my portfolio
                            </a>
                            @if (auth()->user()->username)
                                <a href="{{ route('portfolio.show', auth()->user()->username) }}" class="flex min-h-13 items-center justify-center rounded-md border border-[#182118]/25 bg-[#fffaf0]/70 px-6 py-3 text-sm font-extrabold no-underline">
                                    View public page
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="flex min-h-13 items-center justify-center rounded-md bg-[#182118] px-6 py-3 text-sm font-extrabold text-white no-underline shadow-[0_12px_30px_rgba(24,33,24,0.16)]">
                                Create my portfolio
                            </a>
                            <a href="{{ route('login') }}" class="flex min-h-13 items-center justify-center rounded-md border border-[#182118]/25 bg-[#fffaf0]/70 px-6 py-3 text-sm font-extrabold no-underline">
                                Sign in
                            </a>
                        @endauth
                    </div>

                    <div class="mt-8 flex flex-wrap gap-x-6 gap-y-3 text-sm font-bold text-[#66705f]">
                        <span class="flex items-center gap-2"><span class="text-[#df6b43]">●</span> Free to start</span>
                        <span class="flex items-center gap-2"><span class="text-[#df6b43]">●</span> Public profile link</span>
                        <span class="flex items-center gap-2"><span class="text-[#df6b43]">●</span> Mobile ready</span>
                    </div>
                </div>

                <div class="relative mx-auto w-full max-w-[520px] lg:mx-0">
                    <div class="absolute -left-5 top-12 h-24 w-24 rounded-full bg-[#df6b43]/20 blur-2xl"></div>
                    <div class="absolute -right-6 bottom-10 h-32 w-32 rounded-full bg-[#7c9275]/25 blur-3xl"></div>

                    <div class="relative overflow-hidden rounded-lg border border-[#182118]/12 bg-[#fffaf0] shadow-[0_28px_80px_rgba(24,33,24,0.14)]">
                        <div class="flex h-12 items-center justify-between border-b border-[#182118]/10 px-4">
                            <div class="flex gap-1.5">
                                <span class="h-2.5 w-2.5 rounded-full bg-[#df6b43]"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#d6a94f]"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-[#7c9275]"></span>
                            </div>
                            <span class="rounded-full bg-[#182118]/5 px-3 py-1 text-[10px] font-bold text-[#66705f]">portfolio / jmo</span>
                        </div>

                        <div class="p-5 sm:p-7">
                            <div class="grid grid-cols-[68px_1fr] gap-4 sm:grid-cols-[92px_1fr] sm:gap-5">
                                <div class="grid aspect-square place-items-center rounded-md bg-[#7c9275] text-2xl font-extrabold text-white sm:text-3xl">J</div>
                                <div class="min-w-0 pt-1">
                                    <p class="text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#7c9275]">Designer & developer</p>
                                    <h2 class="mt-1 truncate font-[Source_Serif_4] text-2xl leading-tight sm:text-3xl">Jmo Portfolio</h2>
                                    <p class="mt-2 line-clamp-2 text-xs leading-5 text-[#66705f] sm:text-sm">I create useful digital experiences with thoughtful systems and clear design.</p>
                                </div>
                            </div>

                            <div class="mt-6 flex items-center justify-between">
                                <p class="text-xs font-extrabold uppercase tracking-[0.13em] text-[#66705f]">Selected projects</p>
                                <span class="text-xs text-[#66705f]">01 - 03</span>
                            </div>

                            <div class="mt-3 grid grid-cols-2 gap-3">
                                <article class="overflow-hidden rounded-md border border-[#182118]/10 bg-[#f0eadc]">
                                    <div class="h-24 bg-[linear-gradient(135deg,#315744_0%,#315744_55%,#d7b66d_55%,#d7b66d_100%)] sm:h-32"></div>
                                    <div class="p-3"><p class="truncate text-xs font-extrabold">Commerce system</p><p class="mt-1 text-[10px] text-[#66705f]">Laravel + Vue</p></div>
                                </article>
                                <article class="overflow-hidden rounded-md border border-[#182118]/10 bg-[#f0eadc]">
                                    <div class="h-24 bg-[linear-gradient(160deg,#df6b43_0%,#df6b43_46%,#182118_46%,#182118_100%)] sm:h-32"></div>
                                    <div class="p-3"><p class="truncate text-xs font-extrabold">Creative platform</p><p class="mt-1 text-[10px] text-[#66705f]">Design + API</p></div>
                                </article>
                            </div>
                        </div>
                    </div>

                    <div class="absolute -bottom-5 left-5 hidden items-center gap-3 rounded-md border border-[#182118]/10 bg-white px-4 py-3 shadow-lg sm:flex">
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-[#182118] text-xs font-extrabold text-white">✓</span>
                        <div><p class="text-xs font-extrabold">Profile is live</p><p class="text-[10px] text-[#66705f]">Ready to share</p></div>
                    </div>
                </div>
            </section>

            <section class="border-y border-[#182118]/10 bg-[#fffaf0]/70">
                <div class="mx-auto grid max-w-[1180px] grid-cols-1 divide-y divide-[#182118]/10 px-4 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6 lg:px-8">
                    <div class="py-6 sm:px-6 sm:first:pl-0"><p class="text-2xl font-extrabold">One link</p><p class="mt-1 text-sm text-[#66705f]">Everything in one memorable profile.</p></div>
                    <div class="py-6 sm:px-6"><p class="text-2xl font-extrabold">Full control</p><p class="mt-1 text-sm text-[#66705f]">Edit projects and experience anytime.</p></div>
                    <div class="py-6 sm:px-6 sm:last:pr-0"><p class="text-2xl font-extrabold">Looks polished</p><p class="mt-1 text-sm text-[#66705f]">Designed to work beautifully on mobile.</p></div>
                </div>
            </section>
        </main>
    </div>
</body>
</html>
