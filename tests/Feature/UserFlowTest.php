<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class UserFlowTest extends TestCase
{
    public function test_user_can_access_dashboard_after_login()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/dashboard');
        $response->assertStatus(200);
    }

    public function test_user_can_navigate_to_calendar()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/calendar');
        $response->assertStatus(200);
    }
}
