<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class UserPortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->load(['projects', 'skills', 'experiences']);

        return view('dashboard.portfolio', [
            'user' => $user,
            'projects' => $user->projects()->orderByDesc('is_featured')->orderBy('sort_order')->get(),
            'skills' => $user->skills()->orderBy('category')->orderBy('sort_order')->get(),
            'experiences' => $user->experiences()->orderByDesc('is_current')->orderByDesc('start_date')->get(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'username' => ['required', 'string', 'lowercase', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:50', 'unique:users,username,'. $user->id],
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'avatar' => ['nullable', 'image', 'max:2048'],
            'github' => ['nullable', 'url', 'max:255'],
            'linkedin' => ['nullable', 'url', 'max:255'],
            'website' => ['nullable', 'url', 'max:255'],
        ]);

        $user->fill([
            'username' => $validated['username'],
            'name' => $validated['name'],
            'bio' => $validated['bio'] ?? null,
            'social_links' => array_filter([
                'github' => $validated['github'] ?? null,
                'linkedin' => $validated['linkedin'] ?? null,
                'website' => $validated['website'] ?? null,
            ]),
        ]);

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        return back()->with('status', 'portfolio-updated');
    }

    public function storeProject(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'tech_stack' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ]);

        $slug = Str::slug($validated['title']);
        $originalSlug = $slug;
        $counter = 2;
        while (Project::where('slug', $slug)->exists()) {
            $slug = $originalSlug.'-'.$counter++;
        }

        $thumbnail = $request->hasFile('thumbnail')
            ? $request->file('thumbnail')->store('project-thumbnails', 'public')
            : null;

        Project::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'thumbnail' => $thumbnail,
            'tech_stack' => ! empty($validated['tech_stack'])
                ? array_values(array_filter(array_map('trim', explode(',', $validated['tech_stack']))))
                : [],
            'live_url' => $validated['live_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'project-added');
    }

    public function deleteProject(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 403);
        $project->delete();

        return back()->with('status', 'project-deleted');
    }

    public function updateProject(Request $request, Project $project): RedirectResponse
    {
        abort_unless($project->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'tech_stack' => ['nullable', 'string', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'thumbnail' => ['nullable', 'image', 'max:2048'],
        ]);

        $project->fill([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'tech_stack' => ! empty($validated['tech_stack'])
                ? array_values(array_filter(array_map('trim', explode(',', $validated['tech_stack']))))
                : [],
            'live_url' => $validated['live_url'] ?? null,
            'repo_url' => $validated['repo_url'] ?? null,
            'is_featured' => $request->boolean('is_featured'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        if ($request->hasFile('thumbnail')) {
            $project->thumbnail = $request->file('thumbnail')->store('project-thumbnails', 'public');
        }

        $project->save();

        return back()->with('status', 'project-updated');
    }

    public function storeSkill(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'proficiency' => ['required', 'integer', 'min:1', 'max:100'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Skill::create([
            'user_id' => $request->user()->id,
            ...$validated,
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'skill-added');
    }

    public function deleteSkill(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless($skill->user_id === $request->user()->id, 403);
        $skill->delete();

        return back()->with('status', 'skill-deleted');
    }

    public function updateSkill(Request $request, Skill $skill): RedirectResponse
    {
        abort_unless($skill->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:50'],
            'proficiency' => ['required', 'integer', 'min:1', 'max:100'],
            'icon' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $skill->update($validated);

        return back()->with('status', 'skill-updated');
    }

    public function storeExperience(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        Experience::create([
            'user_id' => $request->user()->id,
            ...$validated,
            'is_current' => $request->boolean('is_current'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'experience-added');
    }

    public function deleteExperience(Request $request, Experience $experience): RedirectResponse
    {
        abort_unless($experience->user_id === $request->user()->id, 403);
        $experience->delete();

        return back()->with('status', 'experience-deleted');
    }

    public function updateExperience(Request $request, Experience $experience): RedirectResponse
    {
        abort_unless($experience->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'company' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $experience->update([
            ...$validated,
            'is_current' => $request->boolean('is_current'),
            'end_date' => $request->boolean('is_current') ? null : ($validated['end_date'] ?? null),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return back()->with('status', 'experience-updated');
    }
}
