<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $chats = ChatConversation::with('lead')
            ->when($request->query('leads'), fn ($q) => $q->whereNotNull('lead_id'))
            ->latest('updated_at')->paginate(30)->withQueryString();

        return view('admin.chats.index', [
            'chats' => $chats,
            'total' => ChatConversation::count(),
            'withLead' => ChatConversation::whereNotNull('lead_id')->count(),
            'today' => ChatConversation::whereDate('created_at', today())->count(),
        ]);
    }

    public function show(ChatConversation $chat)
    {
        return view('admin.chats.show', ['chat' => $chat->load('lead')]);
    }

    public function destroy(ChatConversation $chat)
    {
        $chat->delete();

        return redirect()->route('admin.chats.index')->with('ok', 'Conversation deleted.');
    }
}
