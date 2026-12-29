<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResidentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_approved_resident_profiles_across_pages(): void
    {
        $admin = $this->createAdmin();

        foreach (range(1, 9) as $number) {
            $this->createResident(sprintf('Approved Resident %02d', $number), 'Approved', $number);
        }
        $this->createResident('Pending Resident', 'Pending', 10);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Registered Residents')
            ->assertSee(route('admin.residents.index'))
            ->assertSee('View resident profiles');

        $this->get(route('admin.residents.index'))
            ->assertOk()
            ->assertSee('Registered Residents')
            ->assertSee('Approved Resident 09')
            ->assertSee('resident9@example.com')
            ->assertSee('Resident address 9')
            ->assertDontSee('Approved Resident 01')
            ->assertDontSee('Pending Resident');

        $this->get(route('admin.residents.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Approved Resident 01')
            ->assertDontSee('Pending Resident');
    }

    public function test_guest_cannot_view_registered_resident_profiles(): void
    {
        $this->get(route('admin.residents.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_reject_pending_registration_and_rejected_resident_cannot_login(): void
    {
        $admin = $this->createAdmin();
        $resident = $this->createResident('Pending Resident', 'Pending', 10);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.residents.reject', $resident))
            ->assertSee('Reject');

        $this->post(route('admin.residents.reject', $resident))
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('success', 'Resident registration rejected successfully.');

        $this->assertDatabaseHas('residents', [
            'id' => $resident->id,
            'status' => 'Rejected',
        ]);

        $this->from(route('resident.login'))
            ->post(route('resident.authenticate'), [
                'email' => $resident->email,
                'password' => 'resident-password',
            ])
            ->assertRedirect(route('resident.login'))
            ->assertSessionHasErrors([
                'email' => 'Your registration was rejected. Please contact the barangay office for assistance.',
            ]);

        $this->get(route('resident.dashboard'))
            ->assertRedirect(route('resident.login'));
    }

    public function test_admin_cannot_reject_a_resident_who_is_not_pending(): void
    {
        $admin = $this->createAdmin();
        $resident = $this->createResident('Approved Resident', 'Approved', 10);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.residents.reject', $resident))
            ->assertNotFound();

        $this->assertDatabaseHas('residents', [
            'id' => $resident->id,
            'status' => 'Approved',
        ]);
    }

    public function test_guest_cannot_reject_pending_registrations(): void
    {
        $resident = $this->createResident('Pending Resident', 'Pending', 10);

        $this->post(route('admin.residents.reject', $resident))
            ->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('residents', [
            'id' => $resident->id,
            'status' => 'Pending',
        ]);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
    }

    private function createResident(string $name, string $status, int $number): Resident
    {
        return Resident::create([
            'full_name' => $name,
            'birth_date' => '1990-01-01',
            'sex' => 'Female',
            'address' => "Resident address {$number}",
            'contact_number' => "091700000{$number}",
            'email' => "resident{$number}@example.com",
            'password' => 'resident-password',
            'status' => $status,
        ]);
    }
}
