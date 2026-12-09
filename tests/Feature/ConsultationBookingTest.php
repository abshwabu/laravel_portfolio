<?php

namespace Tests\Feature;

use App\Models\Consultation;
use Carbon\Carbon;
use Tests\TestCase;

class ConsultationBookingTest extends TestCase
{
    public function test_visitor_can_fetch_slots_and_book_free_consultation(): void
    {
        $date = Carbon::now('Africa/Addis_Ababa')->addDays(5)->toDateString();

        Consultation::whereDate('booking_date', $date)->delete();

        $this->getJson("/consultations/slots?date={$date}")
            ->assertOk()
            ->assertJsonStructure(['date', 'slots', 'booked']);

        $response = $this->postJson('/consultations', [
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'booking_date' => $date,
            'time_slot' => '10:30',
            'topic' => 'Project Scoping & MVP Consultation',
            'notes' => 'Looking to build a Laravel SaaS app.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('consultation.time_slot', '10:30');

        // Double-booking the same slot should fail with 422
        $this->postJson('/consultations', [
            'name' => 'Second Client',
            'email' => 'second@example.com',
            'booking_date' => $date,
            'time_slot' => '10:30',
        ])->assertStatus(422);

        // Slots endpoint should now report 10:30 as booked
        $this->getJson("/consultations/slots?date={$date}")
            ->assertOk()
            ->assertJsonFragment(['10:30']);

        // Clean up test record
        Consultation::whereDate('booking_date', $date)->where('email', 'client@example.com')->delete();
    }
}
