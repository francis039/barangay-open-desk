<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminDocumentRequestController extends Controller
{
    public function index(): View
    {
        return view('admin.document-requests.index', [
            'documentRequests' => DocumentRequest::with('resident:id,full_name,email')
                ->latest()
                ->paginate(15),
            'statuses' => DocumentRequest::STATUSES,
        ]);
    }

    public function updateStatus(Request $request, DocumentRequest $documentRequest): RedirectResponse
    {
        $fieldPrefix = 'document_requests.'.$documentRequest->getKey();
        $validated = $request->validate([
            $fieldPrefix.'.status' => [
                'required',
                'string',
                Rule::in(DocumentRequest::STATUSES),
            ],
            $fieldPrefix.'.admin_remarks' => [
                'nullable',
                Rule::requiredIf(
                    $request->input($fieldPrefix.'.status') === DocumentRequest::STATUS_REJECTED
                ),
                'string',
                'max:1000',
            ],
        ], [
            $fieldPrefix.'.admin_remarks.required' => 'Add a reason before rejecting this request.',
        ]);

        $requestDetails = $validated['document_requests'][$documentRequest->getKey()];

        $documentRequest->update([
            'status' => $requestDetails['status'],
            'admin_remarks' => $requestDetails['admin_remarks'] ?? null,
        ]);

        return redirect()
            ->route('admin.document-requests.index')
            ->with('success', 'Document request status updated.');
    }
}
