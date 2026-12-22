<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-lg border border-gray-200 bg-white p-6"><div class="text-3xl font-bold">{{ $projectCount }}</div><div class="mt-1 text-sm text-gray-500">Projects</div></div>
                <div class="rounded-lg border border-gray-200 bg-white p-6"><div class="text-3xl font-bold">{{ $skillCount }}</div><div class="mt-1 text-sm text-gray-500">Skills</div></div>
                <div class="rounded-lg border border-gray-200 bg-white p-6"><div class="text-3xl font-bold">{{ $experienceCount }}</div><div class="mt-1 text-sm text-gray-500">Experiences</div></div>
                <a href="{{ route('messages.index') }}" class="rounded-lg border border-gray-200 bg-white p-6 no-underline"><div class="text-3xl font-bold">{{ $unreadMessageCount }}</div><div class="mt-1 text-sm text-gray-500">Unread messages</div></a>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <h3 class="text-lg font-semibold">Your portfolio</h3>
                <p class="mt-2 text-sm text-gray-600">Manage the profile, projects, skills, and experience shown on your public portfolio.</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('portfolio.manage') }}" class="rounded-md bg-gray-900 px-4 py-2 text-sm font-semibold text-white">Manage portfolio</a>
                    @if (auth()->user()->username)
                        <a href="{{ route('portfolio.show', auth()->user()->username) }}" target="_blank" class="rounded-md border border-gray-800 px-4 py-2 text-sm font-semibold text-gray-800">View public portfolio</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
