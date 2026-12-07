<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\Lead;
use App\Support\ChatAgent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

/**
 * The AI chat widget. The server keeps the conversation, so the visitor only sends the latest message.
 */
class ChatController extends Controller
{
    public function message(Request $request)
    {
        if ($request->filled('company_site')) {
            return response()->json(['ok' => false], 422);
        }
        if (! ChatAgent::enabled()) {
            return response()->json(['ok' => false, 'fallback' => true]);
        }

        $data = $request->validate([
            'message' => 'required|string|max:1200',
            'token' => 'nullable|string|max:48',
            'page' => 'nullable|string|max:500',
        ]);

        $chat = ! empty($data['token']) ? ChatConversation::where('token', $data['token'])->first() : null;
        if (! $chat) {
            $chat = new ChatConversation([
                'token' => Str::random(40),
                'messages' => [],
                'page' => Str::limit((string) ($data['page'] ?? ''), 480, ''),
                'ip' => $request->ip(),
            ]);
        }

        $messages = $chat->messages ?? [];
        if (count($messages) >= 40) {
            return response()->json(['ok' => true, 'token' => $chat->token, 'reply' => 'Thanks for all the detail! The team will take it from here. Please leave your name and email, or book a call, and we will reply within one business day.', 'form' => true]);
        }
        $messages[] = ['role' => 'user', 'content' => trim($data['message'])];

        if (! ChatAgent::takeBudget()) {
            $chat->messages = $messages;
            $chat->message_count = count($messages);
            $chat->save();

            return response()->json(['ok' => true, 'token' => $chat->token, 'reply' => 'Our assistant is taking a short break. Leave your name and email and a person from the team will reply within one business day.', 'form' => true]);
        }

        try {
            // Only the last 16 turns go to the model, to keep each reply fast and cheap.
            $raw = \App\Support\AiWriter::chat(ChatAgent::systemPrompt((string) ($data['page'] ?? '')), array_slice($messages, -16));
        } catch (\Throwable $e) {
            Log::warning('Chat agent failed: '.$e->getMessage());
            $chat->messages = $messages;
            $chat->message_count = count($messages);
            $chat->save();

            return response()->json(['ok' => true, 'token' => $chat->token, 'reply' => 'Sorry, I could not answer just now. Leave your name and email and the team will reply within one business day.', 'form' => true]);
        }

        [$reply, $leadData] = ChatAgent::parse($raw);
        if ($reply === '') {
            $reply = 'Thanks! The team will be in touch shortly.';
        }
        $messages[] = ['role' => 'assistant', 'content' => $reply];
        $chat->messages = $messages;
        $chat->message_count = count($messages);
        $chat->save();

        // Fallback: the visitor typed an email but the model did not tag the lead yet.
        if (! $leadData && ! $chat->lead_id && preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $data['message'], $em)) {
            $leadData = ['email' => $em[0], 'name' => '', 'summary' => ''];
        }

        $saved = false;
        if ($leadData) {
            $saved = $this->saveLead($request, $chat, $leadData);
        }

        return response()->json(['ok' => true, 'token' => $chat->token, 'reply' => $reply, 'lead_saved' => $saved]);
    }

    protected function saveLead(Request $request, ChatConversation $chat, array $d): bool
    {
        $email = strtolower(trim($d['email'] ?? ''));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        $fields = array_filter([
            'name' => Str::limit(trim($d['name'] ?? ''), 140, '') ?: null,
            'email' => $email,
            'phone' => Str::limit(trim($d['phone'] ?? ''), 50, '') ?: null,
            'company' => Str::limit(trim($d['company'] ?? ''), 140, '') ?: null,
            'service_interest' => Str::limit(trim($d['interest'] ?? ''), 150, '') ?: null,
        ]);
        $summary = trim($d['summary'] ?? '');
        $message = ($summary ? $summary."\n\n" : '')."— Chat transcript —\n".Str::limit($chat->transcript(), 4500);

        if ($chat->lead_id && ($lead = Lead::find($chat->lead_id))) {
            $lead->update(array_merge($fields, ['message' => $message]));

            return true;
        }

        $lead = Lead::create(array_merge(LeadController::attribution($request), $fields, [
            'name' => $fields['name'] ?? 'Chat visitor',
            'message' => $message,
            'source' => 'chat',
            'status' => 'new',
        ]));
        $chat->lead_id = $lead->id;
        $chat->save();
        LeadController::notify($lead, 'New lead from the AI chat');

        return true;
    }
}
