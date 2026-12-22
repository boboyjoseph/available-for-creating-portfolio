<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageController extends Controller
{
    public function store(Request $request, string $username): RedirectResponse
    {
        $user = User::query()
            ->where('username', $username)
            ->where('is_active', true)
            ->firstOrFail();

        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_email' => ['required', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:5000'],
        ]);

        Message::create([
            'user_id' => $user->id,
            ...$validated,
        ]);

        return back()->with('contact-status', 'Your message has been sent.');
    }

    public function inbox(Request $request): View
    {
        $messages = $request->user()->messages()
            ->latest()
            ->paginate(12);

        $unreadCount = $request->user()->messages()
            ->where('is_read', false)
            ->count();

        return view('dashboard.messages', compact('messages', 'unreadCount'));
    }

    public function read(Request $request, Message $message): RedirectResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403);
        $message->update(['is_read' => true]);

        return back()->with('status', 'Message marked as read.');
    }

    public function unread(Request $request, Message $message): RedirectResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403);
        $message->update(['is_read' => false]);

        return back()->with('status', 'Message marked as unread.');
    }

    public function destroy(Request $request, Message $message): RedirectResponse
    {
        abort_unless($message->user_id === $request->user()->id, 403);
        $message->delete();

        return back()->with('status', 'Message deleted.');
    }
}
