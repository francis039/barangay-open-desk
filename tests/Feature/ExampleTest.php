<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_resident_registration_page_is_available(): void
    {
        $this->get(route('residents.register'))
            ->assertOk()
            ->assertViewIs('residents.register');
    }

    public function test_resident_can_submit_registration(): void
    {
        $this->post(route('residents.store'), [
            'full_name' => 'Test Resident',
            'birth_date' => '2000-01-01',
            'sex' => 'Male',
            'address' => 'Purok 1, Barangay Bagacay',
            'contact_number' => '09123456789',
            'email' => 'resident@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertRedirect(route('residents.register'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('residents', [
            'email' => 'resident@example.com',
            'status' => 'Pending',
        ]);
    }
}
