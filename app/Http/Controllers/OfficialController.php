<?php

namespace App\Http\Controllers;

use App\Enums\OfficialAvailabilityStatus;
use App\Models\Official;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class OfficialController extends Controller
{
    public function index(): View
    {
        $officials = Official::query()
            ->with('availability')
            ->orderBy('id')
            ->get();
        $availabilityStatuses = OfficialAvailabilityStatus::cases();

        return view('admin.officials.index', compact('officials', 'availabilityStatuses'));
    }

    public function create(): View
    {
        return view('admin.officials.form', [
            'official' => new Official,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = null;
        $imageFile = $request->file('image');

        if ($imageFile instanceof UploadedFile) {
            $imagePath = $this->storeImage($imageFile);

            if ($imagePath === null) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'The photo could not be saved. Please try again.']);
            }
        }

        Official::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Official profile created successfully.');
    }

    public function edit(Official $official): View
    {
        return view('admin.officials.form', compact('official'));
    }

    public function update(Request $request, Official $official): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'position' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $official->image;
        $imageFile = $request->file('image');

        if ($imageFile instanceof UploadedFile) {
            $imagePath = $this->storeImage($imageFile);

            if ($imagePath === null) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'The photo could not be saved. Please try again.']);
            }
        }

        $previousImage = $official->image;

        $official->update([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'image' => $imagePath,
        ]);

        if ($imagePath !== $previousImage) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Official profile updated successfully.');
    }

    public function destroy(Official $official): RedirectResponse
    {
        $imagePath = $official->image;
        $official->delete();
        $this->deleteUploadedImage($imagePath);

        return redirect()
            ->route('admin.officials.index')
            ->with('success', 'Official profile deleted successfully.');
    }

    private function storeImage(UploadedFile $image): ?string
    {
        $storedPath = $image->store('officials', 'public');

        return $storedPath === false ? null : 'storage/'.$storedPath;
    }

    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath === null || ! str_starts_with($imagePath, 'storage/officials/')) {
            return;
        }

        $storedPath = substr($imagePath, strlen('storage/'));

        if (! Storage::disk('public')->delete($storedPath)) {
            Log::warning('Unable to delete an official profile photo.', [
                'path' => $storedPath,
            ]);
        }
    }
}
