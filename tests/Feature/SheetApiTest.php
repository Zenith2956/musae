<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class SheetApiTest extends TestCase
{
    public function test_get_library()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/library');
        $response->assertStatus(200);
    }
}
