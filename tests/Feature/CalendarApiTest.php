<?php

namespace Tests\Feature;

use App\Models\GenericInstrument;
use App\Models\Sheet;
use App\Models\User;
use Tests\TestCase;

class CalendarApiTest extends TestCase
{
    public function test_get_events()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get('/calendar/events');
        $response->assertStatus(200);
    }

    public function test_create_event()
    {
        /** @var User $user */
        $user = User::factory()->create();
        $this->actingAs($user);

        $instrument = GenericInstrument::factory()->create();
        $sheet = Sheet::factory()->create();

        $response = $this->post('/calendar/events', [
            'title' => 'Test event',
            'start' => now()->toDateTimeString(),
            'end' => now()->addHour()->toDateTimeString(),
            'end_training' => now()->addHour()->toDateTimeString(),
            'instrument_id' => $instrument->id,
            'sheet_id' => $sheet->id,
            'link' => 'https://example.com/video.mp4',
        ]);

        $response->assertStatus(201);
    }
}
