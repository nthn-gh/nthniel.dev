<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageRequest;
use App\Models\Message;
use Inertia\Inertia;

class MessageController extends Controller
{
    // Save a message from the Contact form
    public function store(MessageRequest $request)
    {
        Message::create($request->validated());

        Inertia::flash('toast', ['type' => 'success', 'message' => 'Thanks! Your message was sent.']);

        return redirect()->route('home');
    }

    // Show the Inbox page (owner only)
    public function index()
    {
        $messages = Message::orderBy('id', 'desc')->get();

        return Inertia::render('inbox/Index', [
            'messages' => $messages,
        ]);
    }

    // Mark one message as read
    public function markAsRead(Message $message)
    {
        $message->read_at = now();
        $message->save();

        return redirect()->route('inbox.index');
    }
}
