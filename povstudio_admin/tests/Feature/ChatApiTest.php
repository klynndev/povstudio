<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatApiTest extends TestCase
{
    use RefreshDatabase;

    private const VISITOR_ID = '00000000-0000-4000-8000-000000000001';

    private const OTHER_VISITOR_ID = '00000000-0000-4000-8000-000000000002';

    public function test_send_message_creates_conversation_and_assistant_reply(): void
    {
        $response = $this->postJson('/api/chat/messages', [
            'visitor_id' => self::VISITOR_ID,
            'message' => 'cara cetak foto',
            'client_message_id' => 'local-1',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.needs_admin', false)
            ->assertJsonPath('data.user_message.content', 'cara cetak foto')
            ->assertJsonPath('data.assistant_message.role', 'assistant');

        $this->assertStringContainsString('A4', $response->json('data.assistant_message.content'));
        $this->assertDatabaseCount('chat_conversations', 1);
        $this->assertDatabaseCount('chat_messages', 3);
    }

    public function test_unknown_question_returns_admin_fallback(): void
    {
        $response = $this->postJson('/api/chat/messages', [
            'visitor_id' => self::VISITOR_ID,
            'message' => 'apakah kamu bisa memesan tiket konser',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.needs_admin', true);

        $this->assertStringContainsString('hubungi admin', $response->json('data.assistant_message.content'));
    }

    public function test_history_is_scoped_to_visitor(): void
    {
        $send = $this->postJson('/api/chat/messages', [
            'visitor_id' => self::VISITOR_ID,
            'message' => 'bagaimana cara memilih frame',
        ]);

        $conversationId = $send->json('data.conversation_id');

        $this->getJson('/api/chat?visitor_id='.self::VISITOR_ID.'&conversation_id='.$conversationId)
            ->assertOk()
            ->assertJsonCount(3, 'data.messages');

        $this->getJson('/api/chat?visitor_id='.self::OTHER_VISITOR_ID.'&conversation_id='.$conversationId)
            ->assertNotFound();
    }

    public function test_reset_closes_old_conversation_and_starts_new_one(): void
    {
        $send = $this->postJson('/api/chat/messages', [
            'visitor_id' => self::VISITOR_ID,
            'message' => 'kamera tidak bisa digunakan',
        ]);

        $oldConversationId = $send->json('data.conversation_id');

        $this->postJson('/api/chat/reset', [
            'visitor_id' => self::VISITOR_ID,
        ])
            ->assertOk()
            ->assertJsonPath('data.conversation.status', 'active')
            ->assertJsonCount(1, 'data.messages');

        $this->assertDatabaseHas('chat_conversations', [
            'id' => $oldConversationId,
            'status' => 'closed',
        ]);
        $this->assertDatabaseCount('chat_conversations', 2);
        $this->assertDatabaseCount('chat_messages', 4);
    }

    public function test_package_price_question_returns_live_packages(): void
    {
        \Illuminate\Support\Facades\DB::table('photography_packages')->insert([
            'name' => 'Paket Hemat Studio',
            'slug' => 'paket-hemat-studio',
            'description' => 'Sesi cepat',
            'price' => 75000,
            'duration_minutes' => 15,
            'photo_count' => 4,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson('/api/chat/messages', [
            'visitor_id' => self::VISITOR_ID,
            'message' => 'Berapa harga paket foto?',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.needs_admin', false)
            ->assertJsonPath('data.intent', 'packages');

        $reply = $response->json('data.assistant_message.content');
        $this->assertStringContainsString('Paket Hemat Studio', $reply);
        $this->assertStringContainsString('75.000', $reply);
    }
}
