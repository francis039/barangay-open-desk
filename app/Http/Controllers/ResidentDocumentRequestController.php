<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use App\Models\Resident;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ResidentDocumentRequestController extends Controller
{
    public function index(Request $request): View
    {
        /** @var Resident $resident */
        $resident = $request->user('resident');

        return view('residents.requests.index', [
            'requests' => $resident->documentRequests()->latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('residents.requests.create', [
            'documentTypes' => DocumentRequest::DOCUMENT_TYPES,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'document_type' => [
                'required',
                'string',
                Rule::in(DocumentRequest::DOCUMENT_TYPES),
            ],
            'purpose' => ['required', 'string', 'max:2000'],
        ]);

        /** @var Resident $resident */
        $resident = $request->user('resident');

        $resident->documentRequests()->create([
            ...$validated,
            'status' => DocumentRequest::STATUS_PENDING,
        ]);

        return redirect()
            ->route('resident.requests.index')
            ->with('success', 'Your document request was submitted for barangay review.');
    }
}
