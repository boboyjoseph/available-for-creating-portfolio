<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $user->name }} | Portfolio</title>
    <meta name="description" content="{{ Str::limit($user->bio ?: $user->name.'\'s portfolio', 160) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#f4f1ea] text-[#17211b] antialiased">
    <header class="border-b border-[#17211b]/10 bg-[#f4f1ea]/95">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-4 sm:px-5 sm:py-5">
            <a href="{{ route('portfolio.show', $user->username) }}" class="text-lg font-bold">
                {{ $user->name }}
            </a>
            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded border border-[#17211b] px-4 py-2 text-sm font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="rounded border border-[#17211b] px-4 py-2 text-sm font-semibold">Sign in</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        <section class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:px-5 sm:py-16 lg:grid-cols-[240px_1fr] lg:gap-10 lg:py-24">
            <div class="mx-auto w-40 sm:w-52 lg:mx-0 lg:w-full">
                @if ($user->avatar)
                    <img src="{{ route('portfolio.asset', ['path' => $user->avatar]) }}" alt="{{ $user->name }}" class="aspect-square w-full rounded-lg object-cover">
                @else
                    <div class="flex aspect-square w-full items-center justify-center rounded-lg bg-[#d9dfd5] text-5xl font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <div class="max-w-3xl">
                <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-[#61705f]">Portfolio</p>
                <h1 class="text-4xl font-bold leading-tight sm:text-6xl">{{ $user->name }}</h1>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-[#4e5a51]">
                    {{ $user->bio ?: 'Building useful work, one project at a time.' }}
                </p>

                @if (!empty($user->social_links))
                    <div class="mt-8 flex flex-wrap gap-3">
                        @foreach ($user->social_links as $label => $url)
                            @if ($url)
                                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" class="border-b border-[#17211b] pb-1 text-sm font-semibold capitalize">
                                    {{ $label }}
                                </a>
                            @endif
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        @if ($projects->isNotEmpty())
            <section class="border-y border-[#17211b]/10 bg-[#fbfaf7]">
                <div class="mx-auto max-w-6xl px-5 py-16">
                    <div class="mb-8 flex items-end justify-between">
                        <div>
                            <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#61705f]">Selected work</p>
                            <h2 class="mt-2 text-3xl font-bold">Projects</h2>
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        @foreach ($projects as $project)
                            <article class="border border-[#17211b]/10 bg-white p-6">
                                @if ($project->thumbnail)
                                    <img src="{{ route('portfolio.asset', ['path' => $project->thumbnail]) }}" alt="{{ $project->title }}" class="mb-5 aspect-video w-full rounded object-cover">
                                @endif
                                <div class="flex items-start justify-between gap-4">
                                    <h3 class="text-xl font-bold">{{ $project->title }}</h3>
                                    @if ($project->is_featured)
                                        <span class="shrink-0 rounded-full bg-[#d9dfd5] px-3 py-1 text-xs font-bold">Featured</span>
                                    @endif
                                </div>
                                @if ($project->description)
                                    <p class="mt-3 leading-7 text-[#59645b]">{{ $project->description }}</p>
                                @endif
                                @if (!empty($project->tech_stack))
                                    <div class="mt-5 flex flex-wrap gap-2">
                                        @foreach ($project->tech_stack as $technology)
                                            <span class="border border-[#17211b]/15 px-2.5 py-1 text-xs">{{ $technology }}</span>
                                        @endforeach
                                    </div>
                                @endif
                                <div class="mt-6 flex gap-5 text-sm font-bold">
                                    @if ($project->live_url)
                                        <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4">Live project</a>
                                    @endif
                                    @if ($project->repo_url)
                                        <a href="{{ $project->repo_url }}" target="_blank" rel="noopener noreferrer" class="underline underline-offset-4">Source code</a>
                                    @endif
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        @if ($skills->isNotEmpty() || $experiences->isNotEmpty())
            <section class="mx-auto grid max-w-6xl gap-12 px-5 py-16 md:grid-cols-2">
                @if ($skills->isNotEmpty())
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#61705f]">Capabilities</p>
                        <h2 class="mt-2 text-3xl font-bold">Skills</h2>
                        <div class="mt-7 space-y-5">
                            @foreach ($skills as $skill)
                                <div>
                                    <div class="mb-2 flex justify-between text-sm font-semibold">
                                        <span>{{ $skill->icon }} {{ $skill->name }}</span>
                                        <span>{{ $skill->proficiency }}%</span>
                                    </div>
                                    <div class="h-2 overflow-hidden rounded-full bg-[#dde1d8]">
                                        @php
                                            $progressClass = match (true) {
                                                $skill->proficiency >= 90 => 'w-full',
                                                $skill->proficiency >= 80 => 'w-4/5',
                                                $skill->proficiency >= 70 => 'w-[70%]',
                                                $skill->proficiency >= 60 => 'w-3/5',
                                                $skill->proficiency >= 50 => 'w-1/2',
                                                $skill->proficiency >= 40 => 'w-[40%]',
                                                $skill->proficiency >= 30 => 'w-[30%]',
                                                $skill->proficiency >= 20 => 'w-1/5',
                                                default => 'w-[10%]',
                                            };
                                        @endphp
                                        <div class="h-full bg-[#2f4a39] {{ $progressClass }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($experiences->isNotEmpty())
                    <div>
                        <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#61705f]">Experience</p>
                        <h2 class="mt-2 text-3xl font-bold">Career</h2>
                        <div class="mt-7 space-y-6">
                            @foreach ($experiences as $experience)
                                <article class="border-l-2 border-[#2f4a39] pl-5">
                                    <h3 class="font-bold">{{ $experience->role }}</h3>
                                    <p class="mt-1 text-sm font-semibold text-[#61705f]">{{ $experience->company }}</p>
                                    <p class="mt-1 text-sm text-[#737c74]">
                                        {{ $experience->start_date->format('M Y') }} - {{ $experience->is_current ? 'Present' : ($experience->end_date?->format('M Y') ?: 'Present') }}
                                        @if ($experience->location) · {{ $experience->location }} @endif
                                    </p>
                                    @if ($experience->description)
                                        <p class="mt-3 leading-7 text-[#59645b]">{{ $experience->description }}</p>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>
        @endif
        <section class="border-t border-[#17211b]/10 bg-[#17211b] text-white">
            <div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-5 lg:grid-cols-[0.75fr_1.25fr] lg:py-20">
                <div>
                    <p class="text-sm font-bold uppercase tracking-[0.18em] text-[#b6c0b4]">Get in touch</p>
                    <h2 class="mt-3 text-3xl font-bold sm:text-4xl">Have a project or opportunity?</h2>
                    <p class="mt-4 max-w-md leading-7 text-[#d1d7ce]">Send a note directly to {{ $user->name }}. Your message will appear in their private inbox.</p>
                </div>

                <form method="POST" action="{{ route('portfolio.messages.store', $user->username) }}" class="grid gap-4 rounded-lg bg-[#fffef9] p-5 text-[#17211b] sm:grid-cols-2 sm:p-6">
                    @csrf
                    @if (session('contact-status'))
                        <p role="status" class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800 sm:col-span-2">{{ session('contact-status') }}</p>
                    @endif
                    @if ($errors->any())
                        <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 sm:col-span-2">Please check the contact form fields.</div>
                    @endif
                    <div>
                        <label for="sender_name" class="text-sm font-bold">Your name</label>
                        <input id="sender_name" name="sender_name" value="{{ old('sender_name') }}" required class="mt-2 block min-h-11 w-full rounded-md border-[#17211b]/20 bg-white" placeholder="Jane Dela Cruz">
                    </div>
                    <div>
                        <label for="sender_email" class="text-sm font-bold">Email address</label>
                        <input id="sender_email" name="sender_email" type="email" value="{{ old('sender_email') }}" required class="mt-2 block min-h-11 w-full rounded-md border-[#17211b]/20 bg-white" placeholder="jane@example.com">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="subject" class="text-sm font-bold">Subject</label>
                        <input id="subject" name="subject" value="{{ old('subject') }}" class="mt-2 block min-h-11 w-full rounded-md border-[#17211b]/20 bg-white" placeholder="Project inquiry">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="body" class="text-sm font-bold">Message</label>
                        <textarea id="body" name="body" rows="5" required class="mt-2 block w-full rounded-md border-[#17211b]/20 bg-white" placeholder="Tell me about the work you have in mind.">{{ old('body') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <button type="submit" class="min-h-12 w-full rounded-md bg-[#d95f42] px-5 py-3 text-sm font-extrabold text-white sm:w-auto">Send message</button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <footer class="border-t border-[#17211b]/10">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-6 text-sm text-[#61705f]">
            <span>{{ $user->name }}</span>
            <a href="{{ route('portfolio.show', $user->username) }}" class="font-semibold">Back to top</a>
        </div>
    </footer>
</body>
</html>
