<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AcceptanceTest extends TestCase
{
    public function test_application_main_pages_are_accessible()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/dashboard')->assertStatus(200);
        $this->get('/calendar')->assertStatus(200);
        $this->get('/library')->assertStatus(200);
        $this->get('/historique')->assertStatus(200);
        $this->get('/messagerie')->assertStatus(200);
    }
}
