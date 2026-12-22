<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDocumentRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_document_request_queue(): void
    {
        $admin = $this->createAdmin();
        $resident = $this->createResident();
        $resident->documentRequests()->create([
            'document_type' => 'Certificate of Indigency',
            'purpose' => 'Medical assistance',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.document-requests.index'))
            ->assertOk()
            ->assertSee('Certificate of Indigency')
            ->assertSee('Medical assistance');
    }

    public function test_admin_can_update_document_request_status_and_note(): void
    {
        $admin = $this->createAdmin();
        $resident = $this->createResident();
        $documentRequest = $resident->documentRequests()->create([
            'document_type' => 'Certificate of Indigency',
            'purpose' => 'Medical assistance',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->patch(route('admin.document-requests.update-status', $documentRequest), [
                'document_requests' => [
                    $documentRequest->id => [
                        'status' => DocumentRequest::STATUS_READY_FOR_PICKUP,
                        'admin_remarks' => 'Bring a valid ID to the barangay hall.',
                    ],
                ],
            ]);

        $response->assertRedirect(route('admin.document-requests.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('document_requests', [
            'id' => $documentRequest->id,
            'status' => DocumentRequest::STATUS_READY_FOR_PICKUP,
            'admin_remarks' => 'Bring a valid ID to the barangay hall.',
        ]);
    }

    public function test_admin_must_provide_a_reason_to_reject_a_document_request(): void
    {
        $admin = $this->createAdmin();
        $resident = $this->createResident();
        $documentRequest = $resident->documentRequests()->create([
            'document_type' => 'Barangay Clearance',
            'purpose' => 'Employment',
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->patch(route('admin.document-requests.update-status', $documentRequest), [
                'document_requests' => [
                    $documentRequest->id => [
                        'status' => DocumentRequest::STATUS_REJECTED,
                    ],
                ],
            ]);

        $response->assertInvalid([
            'document_requests.'.$documentRequest->id.'.admin_remarks',
        ]);
        $this->assertDatabaseHas('document_requests', [
            'id' => $documentRequest->id,
            'status' => DocumentRequest::STATUS_PENDING,
        ]);
    }

    public function test_resident_cannot_access_admin_document_request_queue(): void
    {
        $resident = $this->createResident();

        $this->actingAs($resident, 'resident')
            ->get(route('admin.document-requests.index'))
            ->assertRedirect(route('admin.login'));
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
