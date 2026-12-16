<?php

namespace Tests\Unit;

use App\Models\Conversation;
use App\Models\Message;
use Tests\TestCase;

class MessageModelTest extends TestCase
{
    public function test_message_belongs_to_conversation()
    {
        $message = Message::factory()->create();
        $this->assertInstanceOf(Conversation::class, $message->conversation);
    }
}
