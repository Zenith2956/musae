<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class RegressionTest extends TestCase
{
    public function test_calendar_route_still_exists()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/calendar/events');
        $response->assertStatus(200);
    }

    public function test_messagerie_route_still_exists()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/messagerie');
        $response->assertStatus(200);
    }
}
