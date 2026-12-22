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
            <div class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">Portfolio updated.</div>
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
                    <input id="avatar" name="avatar" type="file" accept="image/*" class="mt-1 block w-full text-sm">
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
                        <div class="flex items-center justify-between gap-4 rounded-md border border-gray-200 px-4 py-3">
                            <div><div class="font-semibold">{{ $project->title }}</div><div class="text-sm text-gray-500">{{ implode(', ', $project->tech_stack ?? []) }}</div></div>
                            <form method="POST" action="{{ route('portfolio.projects.destroy', $project) }}">
                                @csrf @method('DELETE')
                                <button class="text-sm font-semibold text-red-700">Delete</button>
                            </form>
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
                        <div class="flex items-center justify-between rounded-md border px-3 py-2 text-sm">
                            <span>{{ $skill->icon }} {{ $skill->name }} - {{ $skill->proficiency }}%</span>
                            <form method="POST" action="{{ route('portfolio.skills.destroy', $skill) }}">@csrf @method('DELETE')<button class="text-red-700">Delete</button></form>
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
                        <div class="flex items-center justify-between rounded-md border px-3 py-2 text-sm">
                            <span><strong>{{ $experience->role }}</strong> - {{ $experience->company }}</span>
                            <form method="POST" action="{{ route('portfolio.experiences.destroy', $experience) }}">@csrf @method('DELETE')<button class="text-red-700">Delete</button></form>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
