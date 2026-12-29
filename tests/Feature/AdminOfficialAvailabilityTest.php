<?php

namespace Tests\Feature;

use App\Enums\OfficialAvailabilityStatus;
use App\Models\Admin;
use App\Models\Official;
use App\Models\OfficialAvailability;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOfficialAvailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_official_availability_and_publish_it(): void
    {
        $admin = $this->createAdmin();
        $official = Official::factory()->create();
        $expectedReturn = now()->addHours(2)->startOfMinute();

        $response = $this->actingAs($admin, 'admin')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => OfficialAvailabilityStatus::CurrentlyOut->value,
                        'remarks' => 'Attending an off-site meeting.',
                        'expected_return' => $expectedReturn->format('Y-m-d\TH:i'),
                    ],
                ],
            ]);

        $response->assertRedirect(route('admin.officials.index'))
            ->assertSessionHas('success', $official->name.' availability was updated successfully.');

        $availability = $official->availability()->firstOrFail();
        $this->assertSame(OfficialAvailabilityStatus::CurrentlyOut, $availability->status);
        $this->assertSame('Attending an off-site meeting.', $availability->remarks);
        $this->assertSame($expectedReturn->toDateTimeString(), $availability->expected_return->toDateTimeString());
    }

    public function test_admin_can_view_availability_controls_in_the_official_actions(): void
    {
        $official = Official::factory()->create();

        $this->actingAs($this->createAdmin(), 'admin')
            ->get(route('admin.officials.index'))
            ->assertOk()
            ->assertSee('Manage availability')
            ->assertSee('Save and publish')
            ->assertSee('Currently Out')
            ->assertSee('name="availability['.$official->id.'][status]"', false);
    }

    public function test_stale_status_is_not_preselected_for_admin_confirmation(): void
    {
        $official = Official::factory()->create();
        OfficialAvailability::factory()->for($official)->create([
            'status' => OfficialAvailabilityStatus::Available,
            'updated_at' => now()->subHours(25),
        ]);

        $this->actingAs($this->createAdmin(), 'admin')
            ->get(route('admin.officials.index'))
            ->assertOk()
            ->assertSee('Current status:')
            ->assertSee('Status Unconfirmed')
            ->assertDontSee('<option value="available" selected', false);
    }

    public function test_public_homepage_shows_fresh_status_and_marks_stale_status_unconfirmed(): void
    {
        config(['officials.availability_stale_after_hours' => 2]);

        $freshOfficial = Official::factory()->create([
            'name' => 'Fresh Official',
        ]);
        $expectedReturn = now()->addHour();
        $updatedAt = now()->subHour();
        OfficialAvailability::factory()->for($freshOfficial)->create([
            'status' => OfficialAvailabilityStatus::CurrentlyOut,
            'remarks' => '<script>alert(1)</script>',
            'expected_return' => $expectedReturn,
            'updated_at' => $updatedAt,
        ]);

        $staleOfficial = Official::factory()->create([
            'name' => 'Stale Official',
        ]);
        OfficialAvailability::factory()->for($staleOfficial)->create([
            'status' => OfficialAvailabilityStatus::Available,
            'remarks' => 'This old remark must not be displayed.',
            'updated_at' => now()->subHours(3),
        ]);

        Official::factory()->create([
            'name' => 'Unconfirmed Official',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Currently Out')
            ->assertSee('Expected back')
            ->assertSee($expectedReturn->format('M j, Y g:i A'))
            ->assertSee('Status Unconfirmed')
            ->assertSee('No availability update yet')
            ->assertSee('Last updated')
            ->assertSee($updatedAt->copy()->setTimezone('Asia/Manila')->format('M j, Y g:i A'))
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('This old remark must not be displayed.')
            ->assertDontSee('Available');
    }

    public function test_currently_out_requires_a_future_expected_return(): void
    {
        $official = Official::factory()->create();

        $response = $this->from(route('admin.officials.index'))
            ->actingAs($this->createAdmin(), 'admin')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => OfficialAvailabilityStatus::CurrentlyOut->value,
                        'remarks' => 'Away from the hall.',
                    ],
                ],
            ]);

        $response->assertInvalid([
            'availability.'.$official->id.'.expected_return' => 'An expected return time is required when the official is currently out.',
        ]);
        $this->assertDatabaseMissing('official_availability', [
            'official_id' => $official->id,
        ]);
    }

    public function test_currently_out_rejects_an_expected_return_in_the_past(): void
    {
        $official = Official::factory()->create();

        $response = $this->from(route('admin.officials.index'))
            ->actingAs($this->createAdmin(), 'admin')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => OfficialAvailabilityStatus::CurrentlyOut->value,
                        'expected_return' => now()->subHour()->format('Y-m-d\TH:i'),
                    ],
                ],
            ]);

        $response->assertInvalid('availability.'.$official->id.'.expected_return');
        $this->assertDatabaseMissing('official_availability', [
            'official_id' => $official->id,
        ]);
    }

    public function test_invalid_status_is_rejected_without_changing_existing_availability(): void
    {
        $official = Official::factory()->create();
        $availability = OfficialAvailability::factory()->for($official)->create([
            'status' => OfficialAvailabilityStatus::Available,
        ]);

        $response = $this->from(route('admin.officials.index'))
            ->actingAs($this->createAdmin(), 'admin')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => 'available<script>',
                        'remarks' => 'Invalid update',
                    ],
                ],
            ]);

        $response->assertInvalid('availability.'.$official->id.'.status');
        $this->assertSame(OfficialAvailabilityStatus::Available, $availability->fresh()->status);
        $this->assertDatabaseCount('official_availability', 1);
    }

    public function test_guest_cannot_update_official_availability(): void
    {
        $official = Official::factory()->create();

        $this->put(route('admin.officials.availability.update', $official), [
            'availability' => [
                $official->id => [
                    'status' => OfficialAvailabilityStatus::Available->value,
                ],
            ],
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseMissing('official_availability', [
            'official_id' => $official->id,
        ]);
    }

    public function test_resident_cannot_update_official_availability(): void
    {
        $official = Official::factory()->create();

        $this->actingAs($this->createResident(), 'resident')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => OfficialAvailabilityStatus::Available->value,
                    ],
                ],
            ])
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseMissing('official_availability', [
            'official_id' => $official->id,
        ]);
    }

    public function test_changing_from_currently_out_clears_expected_return_time(): void
    {
        $admin = $this->createAdmin();
        $official = Official::factory()->create();
        $availability = OfficialAvailability::factory()->for($official)->create([
            'status' => OfficialAvailabilityStatus::CurrentlyOut,
            'expected_return' => now()->addHour(),
        ]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.officials.availability.update', $official), [
                'availability' => [
                    $official->id => [
                        'status' => OfficialAvailabilityStatus::Available->value,
                        'remarks' => '',
                    ],
                ],
            ])
            ->assertRedirect(route('admin.officials.index'))
            ->assertSessionHas('success');

        $this->assertNull($availability->fresh()->expected_return);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
    }

    private function createResident(): Resident
    {
        return Resident::create([
            'full_name' => 'Test Resident',
            'birth_date' => '2000-01-01',
            'sex' => 'Male',
            'address' => 'Purok 1, Barangay Bagacay',
            'contact_number' => '09123456789',
            'email' => 'resident@example.com',
            'password' => 'password123',
            'status' => 'Approved',
        ]);
    }
}
