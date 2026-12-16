<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\User;
use Tests\TestCase;

class MessagerieIntegrationTest extends TestCase
{
    public function test_user_can_create_conversation_and_send_message()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $conversation = Conversation::factory()->create();
        $conversation->users()->attach($user->id);

        $response = $this->postJson("/messagerie/{$conversation->id}/messages", [
            'content' => 'Hello world',
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('messages', [
            'content' => 'Hello world',
            'conversation_id' => $conversation->id,
            'user_id' => $user->id,
        ]);
    }
}
