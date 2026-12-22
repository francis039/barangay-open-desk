<?php

namespace Tests\Feature;

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_resident_can_load_dashboard_without_requests(): void
    {
        $resident = Resident::create([
            'full_name' => 'Test Resident',
            'birth_date' => '2000-01-01',
            'sex' => 'Male',
            'address' => 'Purok 1, Barangay Bagacay',
            'contact_number' => '09123456789',
            'email' => 'resident@example.com',
            'password' => 'password123',
            'status' => 'Approved',
        ]);

        $response = $this->actingAs($resident, 'resident')
            ->get(route('resident.dashboard'));

        $response->assertOk()
            ->assertViewIs('residents.dashboard')
            ->assertViewHas('pendingRequests', 0);
    }

    public function test_dashboard_counts_requests_by_their_current_status(): void
    {
        $resident = Resident::create([
            'full_name' => 'Test Resident',
            'birth_date' => '2000-01-01',
            'sex' => 'Male',
            'address' => 'Purok 1, Barangay Bagacay',
            'contact_number' => '09123456789',
            'email' => 'resident@example.com',
            'password' => 'password123',
            'status' => 'Approved',
        ]);

        $resident->documentRequests()->createMany([
            ['document_type' => 'Certificate of Indigency', 'purpose' => 'Medical help', 'status' => DocumentRequest::STATUS_PENDING],
            ['document_type' => 'Barangay Clearance', 'purpose' => 'Employment', 'status' => DocumentRequest::STATUS_PROCESSING],
            ['document_type' => 'Certificate of Residency', 'purpose' => 'School', 'status' => DocumentRequest::STATUS_READY_FOR_PICKUP],
            ['document_type' => 'Business Clearance', 'purpose' => 'Business permit', 'status' => DocumentRequest::STATUS_RELEASED],
            ['document_type' => 'Barangay Clearance', 'purpose' => 'Employment', 'status' => DocumentRequest::STATUS_REJECTED],
        ]);

        $response = $this->actingAs($resident, 'resident')
            ->get(route('resident.dashboard'));

        $response->assertOk()
            ->assertViewHas('totalRequests', 5)
            ->assertViewHas('pendingRequests', 1)
            ->assertViewHas('processingRequests', 1)
            ->assertViewHas('readyForPickupRequests', 1)
            ->assertViewHas('completedRequests', 1);
    }
}
