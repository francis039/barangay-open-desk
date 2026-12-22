<?php

namespace Tests\Feature;

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentDocumentRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_resident_login_from_request_form(): void
    {
        $this->get(route('resident.requests.create'))
            ->assertRedirect(route('resident.login'));
    }

    public function test_resident_submits_request_for_their_own_account(): void
    {
        $resident = $this->createResident('requester@example.com');
        $anotherResident = $this->createResident('another@example.com');

        $response = $this->actingAs($resident, 'resident')
            ->post(route('resident.requests.store'), [
                'document_type' => 'Certificate of Indigency',
                'purpose' => 'Educational assistance',
                'resident_id' => $anotherResident->id,
            ]);

        $response->assertRedirect(route('resident.requests.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('document_requests', [
            'resident_id' => $resident->id,
            'document_type' => 'Certificate of Indigency',
            'purpose' => 'Educational assistance',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $this->assertDatabaseMissing('document_requests', [
            'resident_id' => $anotherResident->id,
            'document_type' => 'Certificate of Indigency',
        ]);
    }

    public function test_resident_cannot_submit_an_unlisted_document_type(): void
    {
        $resident = $this->createResident('requester@example.com');

        $response = $this->actingAs($resident, 'resident')
            ->post(route('resident.requests.store'), [
                'document_type' => 'Fake Certificate',
                'purpose' => 'Testing',
            ]);

        $response->assertInvalid(['document_type']);
        $this->assertDatabaseCount('document_requests', 0);
    }

    public function test_resident_request_history_does_not_show_other_residents_requests(): void
    {
        $resident = $this->createResident('requester@example.com');
        $anotherResident = $this->createResident('another@example.com');

        $resident->documentRequests()->create([
            'document_type' => 'Certificate of Residency',
            'purpose' => 'School enrollment',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $anotherResident->documentRequests()->create([
            'document_type' => 'Business Clearance',
            'purpose' => 'Another resident private purpose',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($resident, 'resident')
            ->get(route('resident.requests.index'));

        $response->assertOk()
            ->assertSee('Certificate of Residency')
            ->assertDontSee('Another resident private purpose');
    }

    private function createResident(string $email): Resident
    {
        return Resident::create([
            'full_name' => 'Test Resident',
            'birth_date' => '2000-01-01',
            'sex' => 'Male',
            'address' => 'Purok 1, Barangay Bagacay',
            'contact_number' => '09123456789',
            'email' => $email,
            'password' => 'password123',
            'status' => 'Approved',
        ]);
    }
}
