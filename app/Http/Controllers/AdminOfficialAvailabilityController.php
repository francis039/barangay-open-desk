<?php

namespace App\Http\Controllers;

use App\Enums\OfficialAvailabilityStatus;
use App\Models\Official;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminOfficialAvailabilityController extends Controller
{
    public function update(Request $request, Official $official): RedirectResponse
    {
        $fieldPrefix = 'availability.'.$official->getKey();

        $validated = $request->validate([
            $fieldPrefix.'.status' => ['required', Rule::enum(OfficialAvailabilityStatus::class)],
            $fieldPrefix.'.remarks' => ['nullable', 'string', 'max:1000'],
            $fieldPrefix.'.expected_return' => [
                'exclude_unless:'.$fieldPrefix.'.status,'.OfficialAvailabilityStatus::CurrentlyOut->value,
                'required',
                'date',
                'after:now',
            ],
        ], [
            $fieldPrefix.'.expected_return.required' => 'An expected return time is required when the official is currently out.',
        ]);

        $availability = $validated['availability'][$official->getKey()];

        $official->availability()->updateOrCreate([], [
            'status' => $availability['status'],
            'remarks' => $availability['remarks'] ?? null,
            'expected_return' => $availability['expected_return'] ?? null,
        ]);

        return redirect()
            ->route('admin.officials.index')
            ->with('success', $official->name.' availability was updated successfully.');
    }
}
