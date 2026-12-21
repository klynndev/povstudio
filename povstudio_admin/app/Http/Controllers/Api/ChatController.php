<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Chat\ChatHistoryRequest;
use App\Http\Requests\Chat\ResetChatRequest;
use App\Http\Requests\Chat\SendChatMessageRequest;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\ChatFaqService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    public function __construct(private readonly ChatFaqService $faq) {}

    public function show(ChatHistoryRequest $request): JsonResponse
    {
        $conversation = $this->findOrCreateConversation(
            $request->string('visitor_id')->toString(),
            $request->integer('conversation_id') ?: null,
        );

        return response()->json([
            'data' => $this->conversationPayload($conversation),
        ]);
    }

    public function store(SendChatMessageRequest $request): JsonResponse
    {
        $result = DB::transaction(function () use ($request): array {
            $conversation = $this->findOrCreateConversation(
                $request->string('visitor_id')->toString(),
                $request->integer('conversation_id') ?: null,
            );

            $text = $request->string('message')->toString();
            $userMessage = $this->appendMessage($conversation, [
                'client_message_id' => $request->input('client_message_id'),
                'role' => ChatMessage::ROLE_USER,
                'content' => $text,
            ]);

            $answer = $this->faq->answer($text);
            $assistantMessage = $this->appendMessage($conversation, [
                'role' => ChatMessage::ROLE_ASSISTANT,
                'content' => $answer['answer'],
                'needs_admin' => $answer['needs_admin'],
                'is_offline' => false,
            ]);

            return compact('conversation', 'userMessage', 'assistantMessage', 'answer');
        });

        return response()->json([
            'data' => [
                'conversation_id' => $result['conversation']->id,
                'user_message' => $this->messagePayload($result['userMessage']),
                'assistant_message' => $this->messagePayload($result['assistantMessage']),
                'needs_admin' => $result['answer']['needs_admin'],
                'intent' => $result['answer']['intent'],
            ],
        ], 201);
    }

    public function reset(ResetChatRequest $request): JsonResponse
    {
        $conversation = DB::transaction(function () use ($request): ChatConversation {
            $visitorId = $request->string('visitor_id')->toString();

            ChatConversation::query()
                ->where('visitor_id', $visitorId)
                ->where('status', 'active')
                ->update(['status' => 'closed']);

            return $this->createConversation($visitorId);
        });

        return response()->json([
            'data' => $this->conversationPayload($conversation),
        ]);
    }

    private function findOrCreateConversation(string $visitorId, ?int $conversationId): ChatConversation
    {
        if ($conversationId !== null) {
            $conversation = ChatConversation::query()
                ->where('visitor_id', $visitorId)
                ->where('status', 'active')
                ->find($conversationId);

            abort_if($conversation === null, 404, 'Percakapan tidak ditemukan.');

            return $conversation;
        }

        $conversation = ChatConversation::query()
            ->where('visitor_id', $visitorId)
            ->where('status', 'active')
            ->latest('id')
            ->first();

        return $conversation ?? $this->createConversation($visitorId);
    }

    private function createConversation(string $visitorId): ChatConversation
    {
        $conversation = ChatConversation::create([
            'visitor_id' => $visitorId,
            'status' => 'active',
        ]);

        $this->appendMessage($conversation, [
            'role' => ChatMessage::ROLE_ASSISTANT,
            'content' => ChatFaqService::GREETING,
        ]);

        return $conversation;
    }

    private function appendMessage(ChatConversation $conversation, array $attributes): ChatMessage
    {
        $message = $conversation->messages()->create($attributes);

        $conversation->forceFill([
            'last_message_at' => $message->created_at,
        ])->save();

        return $message;
    }

    private function conversationPayload(ChatConversation $conversation): array
    {
        $conversation->load('messages');

        return [
            'conversation' => [
                'id' => $conversation->id,
                'visitor_id' => $conversation->visitor_id,
                'status' => $conversation->status,
                'last_message_at' => $conversation->last_message_at?->toIso8601String(),
            ],
            'messages' => $conversation->messages
                ->map(fn (ChatMessage $message) => $this->messagePayload($message))
                ->values(),
            'quick_prompts' => ChatFaqService::QUICK_PROMPTS,
        ];
    }

    private function messagePayload(ChatMessage $message): array
    {
        return [
            'id' => (string) $message->id,
            'role' => $message->role,
            'content' => $message->content,
            'needs_admin' => $message->needs_admin,
            'is_offline' => $message->is_offline,
            'created_at' => $message->created_at?->toIso8601String(),
        ];
    }
}
