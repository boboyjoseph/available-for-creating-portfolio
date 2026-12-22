<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Messages</h2>
            @if ($unreadCount > 0)
                <span class="rounded-full bg-[#17211b] px-3 py-1 text-xs font-bold text-white">{{ $unreadCount }} unread</span>
            @endif
        </div>
    </x-slot>

    <div class="mx-auto max-w-5xl px-3 py-6 sm:px-6 sm:py-10 lg:px-8">
        @if (session('status'))
            <div role="status" class="mb-5 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
        @endif

        @if ($messages->isEmpty())
            <section class="rounded-lg border border-gray-200 bg-white px-6 py-16 text-center">
                <p class="text-lg font-bold text-gray-900">No messages yet</p>
                <p class="mt-2 text-sm text-gray-500">Messages sent through your public portfolio will appear here.</p>
            </section>
        @else
            <section class="space-y-3">
                @foreach ($messages as $message)
                    <article class="rounded-lg border px-4 py-5 sm:px-5 {{ $message->is_read ? 'border-gray-200 bg-white' : 'border-[#17211b]/30 bg-[#f7f8f4]' }}">
                        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    @unless ($message->is_read)
                                        <span class="h-2 w-2 rounded-full bg-[#d95f42]" aria-label="Unread"></span>
                                    @endunless
                                    <h3 class="font-bold text-gray-900">{{ $message->subject ?: 'Portfolio inquiry' }}</h3>
                                </div>
                                <p class="mt-1 text-sm text-gray-600">
                                    {{ $message->sender_name }} · <a href="mailto:{{ $message->sender_email }}" class="underline underline-offset-2">{{ $message->sender_email }}</a>
                                </p>
                            </div>
                            <time class="shrink-0 text-xs text-gray-500">{{ $message->created_at->diffForHumans() }}</time>
                        </div>

                        <p class="mt-4 whitespace-pre-line leading-7 text-gray-700">{{ $message->body }}</p>

                        <div class="mt-5 flex flex-wrap gap-2">
                            @unless ($message->is_read)
                                <form method="POST" action="{{ route('messages.read', $message) }}">@csrf @method('PATCH')<button class="min-h-11 rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Mark read</button></form>
                            @else
                                <form method="POST" action="{{ route('messages.unread', $message) }}">@csrf @method('PATCH')<button class="min-h-11 rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700">Mark unread</button></form>
                            @endunless
                            <a href="mailto:{{ $message->sender_email }}?subject={{ rawurlencode('Re: '.($message->subject ?: 'Portfolio inquiry')) }}" class="min-h-11 flex items-center rounded-md bg-[#17211b] px-4 py-2 text-sm font-semibold text-white">Reply</a>
                            <form method="POST" action="{{ route('messages.destroy', $message) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="min-h-11 px-2 py-2 text-sm font-semibold text-red-700">Delete</button></form>
                        </div>
                    </article>
                @endforeach
            </section>

            <div class="mt-6">{{ $messages->links() }}</div>
        @endif
    </div>
</x-app-layout>
