<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col items-start justify-between gap-3 sm:flex-row sm:items-center">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Manage portfolio</h2>
            @if ($user->username)
                <a href="{{ route('portfolio.show', $user->username) }}" target="_blank" class="rounded-md border border-gray-800 px-4 py-2 text-sm font-semibold text-gray-800">
                    View public portfolio
                </a>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-7xl space-y-6 px-3 py-6 sm:px-6 sm:py-10 lg:px-8">
        @if (session('status'))
            @php
                $statusMessage = match (session('status')) {
                    'portfolio-updated' => 'Profile saved successfully.',
                    'project-added' => 'Project added to your portfolio.',
                    'project-updated' => 'Project changes saved.',
                    'project-deleted' => 'Project removed from your portfolio.',
                    'skill-added' => 'Skill added to your portfolio.',
                    'skill-updated' => 'Skill changes saved.',
                    'skill-deleted' => 'Skill removed from your portfolio.',
                    'experience-added' => 'Experience added to your portfolio.',
                    'experience-updated' => 'Experience changes saved.',
                    'experience-deleted' => 'Experience removed from your portfolio.',
                    default => 'Your portfolio has been updated.',
                };
            @endphp
            <div role="status" class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ $statusMessage }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Please check these fields:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold">Profile</h3>
            <form method="POST" action="{{ route('portfolio.profile.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 md:grid-cols-2">
                @csrf
                <div>
                    <label for="name" class="text-sm font-medium text-gray-700">Name</label>
                    <input id="name" name="name" value="{{ old('name', $user->name) }}" required class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label for="username" class="text-sm font-medium text-gray-700">Portfolio username</label>
                    <input id="username" name="username" value="{{ old('username', $user->username) }}" required class="mt-1 block w-full rounded-md border-gray-300">
                    <p class="mt-1 text-xs text-gray-500">Public URL: /portfolio/{{ old('username', $user->username) }}</p>
                </div>
                <div class="md:col-span-2">
                    <label for="bio" class="text-sm font-medium text-gray-700">Bio</label>
                    <textarea id="bio" name="bio" rows="4" class="mt-1 block w-full rounded-md border-gray-300">{{ old('bio', $user->bio) }}</textarea>
                </div>
                <div>
                    <label for="avatar" class="text-sm font-medium text-gray-700">Avatar</label>
                    @if ($user->avatar)
                        <img src="{{ route('portfolio.asset', ['path' => $user->avatar]) }}" alt="Current profile photo" class="mb-3 mt-2 h-20 w-20 rounded-full border border-gray-200 object-cover">
                    @else
                        <p class="mb-2 mt-1 text-xs text-gray-500">No profile photo uploaded yet.</p>
                    @endif
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="mt-1 block w-full text-sm">
                    <p class="mt-1 text-xs text-gray-500">Choose a JPG, PNG, or WebP image up to 2 MB.</p>
                </div>
                <div></div>
                @foreach (['github' => 'GitHub', 'linkedin' => 'LinkedIn', 'website' => 'Website'] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="text-sm font-medium text-gray-700">{{ $label }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="url" value="{{ old($field, $user->social_links[$field] ?? '') }}" class="mt-1 block w-full rounded-md border-gray-300" placeholder="https://">
                    </div>
                @endforeach
                <div class="md:col-span-2">
                    <button type="submit" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Save profile</button>
                </div>
            </form>
        </section>

        <section class="rounded-lg border border-gray-200 bg-white p-6">
            <h3 class="text-lg font-semibold">Add project</h3>
            <form method="POST" action="{{ route('portfolio.projects.store') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 md:grid-cols-2">
                @csrf
                <div>
                    <label class="text-sm font-medium text-gray-700">Title</label>
                    <input name="title" required class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Tech stack</label>
                    <input name="tech_stack" placeholder="Laravel, Vue, Tailwind" class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Live URL</label>
                    <input name="live_url" type="url" class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Repository URL</label>
                    <input name="repo_url" type="url" class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Thumbnail</label>
                    <input name="thumbnail" type="file" accept="image/*" class="mt-1 block w-full text-sm">
                </div>
                <div>
                    <label class="text-sm font-medium text-gray-700">Sort order</label>
                    <input name="sort_order" type="number" min="0" value="0" class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <label class="flex items-center gap-2 text-sm md:col-span-2">
                    <input name="is_featured" type="checkbox" value="1" class="rounded border-gray-300">
                    Featured project
                </label>
                <div class="md:col-span-2"><button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Add project</button></div>
            </form>

            @if ($projects->isNotEmpty())
                <div class="mt-8 space-y-3">
                    @foreach ($projects as $project)
                        <div class="rounded-md border border-gray-200 p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="min-w-0"><div class="font-semibold">{{ $project->title }}</div><div class="text-sm text-gray-500">{{ implode(', ', $project->tech_stack ?? []) }}</div></div>
                                <details class="group">
                                    <summary class="min-h-11 cursor-pointer list-none rounded-md border border-gray-300 px-4 py-2 text-center text-sm font-semibold text-gray-700">Edit</summary>
                                    <form method="POST" action="{{ route('portfolio.projects.update', $project) }}" enctype="multipart/form-data" class="mt-4 grid w-full gap-4 border-t border-gray-100 pt-4 sm:grid-cols-2">
                                        @csrf @method('PUT')
                                        <input name="title" value="{{ $project->title }}" required aria-label="Project title" class="rounded-md border-gray-300">
                                        <input name="tech_stack" value="{{ implode(', ', $project->tech_stack ?? []) }}" aria-label="Technologies" placeholder="Laravel, Vue" class="rounded-md border-gray-300">
                                        <textarea name="description" rows="3" aria-label="Project description" placeholder="Description" class="rounded-md border-gray-300 sm:col-span-2">{{ $project->description }}</textarea>
                                        <input name="live_url" type="url" value="{{ $project->live_url }}" aria-label="Live URL" placeholder="Live URL" class="rounded-md border-gray-300">
                                        <input name="repo_url" type="url" value="{{ $project->repo_url }}" aria-label="Repository URL" placeholder="Repository URL" class="rounded-md border-gray-300">
                                        <input name="thumbnail" type="file" accept="image/*" aria-label="Replace project thumbnail" class="text-sm sm:col-span-2">
                                        <input name="sort_order" type="number" min="0" value="{{ $project->sort_order }}" aria-label="Sort order" class="rounded-md border-gray-300">
                                        <label class="flex items-center gap-2 text-sm"><input name="is_featured" type="checkbox" value="1" @checked($project->is_featured) class="rounded border-gray-300">Featured project</label>
                                        <div class="sm:col-span-2"><button class="min-h-11 rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Save changes</button></div>
                                    </form>
                                    <form method="POST" action="{{ route('portfolio.projects.destroy', $project) }}" onsubmit="return confirm('Delete this project?')" class="mt-2">
                                        @csrf @method('DELETE')<button class="min-h-10 px-2 text-sm font-semibold text-red-700">Delete project</button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="grid gap-6 md:grid-cols-2">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h3 class="text-lg font-semibold">Skills</h3>
                <form method="POST" action="{{ route('portfolio.skills.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <input name="name" required placeholder="Skill name" class="block w-full rounded-md border-gray-300">
                    <select name="category" class="block w-full rounded-md border-gray-300">
                        <option value="backend">Backend</option><option value="frontend">Frontend</option><option value="mobile">Mobile</option><option value="database">Database</option><option value="devops">DevOps</option><option value="design">Design</option><option value="tools">Tools</option><option value="other">Other</option>
                    </select>
                    <input name="proficiency" type="number" min="1" max="100" value="50" required class="block w-full rounded-md border-gray-300">
                    <input name="icon" placeholder="Icon or emoji" class="block w-full rounded-md border-gray-300">
                    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Add skill</button>
                </form>
                <div class="mt-6 space-y-2">
                    @foreach ($skills as $skill)
                        <div class="rounded-md border p-3">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span>{{ $skill->icon }} {{ $skill->name }} - {{ $skill->proficiency }}%</span>
                                <details>
                                    <summary class="min-h-10 cursor-pointer list-none rounded border px-3 py-2 text-center font-semibold">Edit</summary>
                                    <form method="POST" action="{{ route('portfolio.skills.update', $skill) }}" class="mt-3 grid gap-3 border-t pt-3">
                                        @csrf @method('PUT')
                                        <input name="name" value="{{ $skill->name }}" required aria-label="Skill name" class="rounded-md border-gray-300">
                                        <select name="category" aria-label="Skill category" class="rounded-md border-gray-300">
                                            @foreach (['backend' => 'Backend', 'frontend' => 'Frontend', 'mobile' => 'Mobile', 'database' => 'Database', 'devops' => 'DevOps', 'design' => 'Design', 'tools' => 'Tools', 'other' => 'Other'] as $value => $label)
                                                <option value="{{ $value }}" @selected($skill->category === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                        <input name="proficiency" type="number" min="1" max="100" value="{{ $skill->proficiency }}" required aria-label="Proficiency" class="rounded-md border-gray-300">
                                        <input name="icon" value="{{ $skill->icon }}" aria-label="Icon" placeholder="Icon or emoji" class="rounded-md border-gray-300">
                                        <button class="min-h-11 rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Save skill</button>
                                    </form>
                                    <form method="POST" action="{{ route('portfolio.skills.destroy', $skill) }}" onsubmit="return confirm('Delete this skill?')" class="mt-2">
                                        @csrf @method('DELETE')<button class="min-h-10 px-2 text-sm font-semibold text-red-700">Delete skill</button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h3 class="text-lg font-semibold">Experience</h3>
                <form method="POST" action="{{ route('portfolio.experiences.store') }}" class="mt-5 space-y-4">
                    @csrf
                    <input name="company" required placeholder="Company" class="block w-full rounded-md border-gray-300">
                    <input name="role" required placeholder="Role" class="block w-full rounded-md border-gray-300">
                    <input name="location" placeholder="Location" class="block w-full rounded-md border-gray-300">
                    <textarea name="description" rows="3" placeholder="Description" class="block w-full rounded-md border-gray-300"></textarea>
                    <div class="grid grid-cols-2 gap-3"><input name="start_date" type="date" required class="rounded-md border-gray-300"><input name="end_date" type="date" class="rounded-md border-gray-300"></div>
                    <label class="flex items-center gap-2 text-sm"><input name="is_current" type="checkbox" value="1" class="rounded border-gray-300">Currently working here</label>
                    <button class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Add experience</button>
                </form>
                <div class="mt-6 space-y-2">
                    @foreach ($experiences as $experience)
                        <div class="rounded-md border p-3">
                            <div class="flex items-center justify-between gap-3 text-sm">
                                <span><strong>{{ $experience->role }}</strong> - {{ $experience->company }}</span>
                                <details>
                                    <summary class="min-h-10 cursor-pointer list-none rounded border px-3 py-2 text-center font-semibold">Edit</summary>
                                    <form method="POST" action="{{ route('portfolio.experiences.update', $experience) }}" class="mt-3 grid gap-3 border-t pt-3">
                                        @csrf @method('PUT')
                                        <input name="company" value="{{ $experience->company }}" required aria-label="Company" class="rounded-md border-gray-300">
                                        <input name="role" value="{{ $experience->role }}" required aria-label="Role" class="rounded-md border-gray-300">
                                        <input name="location" value="{{ $experience->location }}" aria-label="Location" placeholder="Location" class="rounded-md border-gray-300">
                                        <textarea name="description" rows="3" aria-label="Description" placeholder="Description" class="rounded-md border-gray-300">{{ $experience->description }}</textarea>
                                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                                            <input name="start_date" type="date" value="{{ $experience->start_date->format('Y-m-d') }}" required aria-label="Start date" class="rounded-md border-gray-300">
                                            <input name="end_date" type="date" value="{{ $experience->end_date?->format('Y-m-d') }}" aria-label="End date" class="rounded-md border-gray-300">
                                        </div>
                                        <label class="flex items-center gap-2 text-sm"><input name="is_current" type="checkbox" value="1" @checked($experience->is_current) class="rounded border-gray-300">Currently working here</label>
                                        <button class="min-h-11 rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Save experience</button>
                                    </form>
                                    <form method="POST" action="{{ route('portfolio.experiences.destroy', $experience) }}" onsubmit="return confirm('Delete this experience?')" class="mt-2">
                                        @csrf @method('DELETE')<button class="min-h-10 px-2 text-sm font-semibold text-red-700">Delete experience</button>
                                    </form>
                                </details>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
