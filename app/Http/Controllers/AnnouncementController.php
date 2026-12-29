<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    // Display all announcements in admin panel
    public function index(): View
    {
        $announcements = Announcement::latest()->get();

        return view('admin.announcements.index', compact('announcements'));
    }

    // Display create form
    public function create(): View
    {
        return view('admin.announcements.create', [
            'announcement' => new Announcement(['is_published' => true]),
        ]);
    }

    // Save new announcement
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')
                ->store('announcements', 'public');
        }

        Announcement::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_published' => $validated['is_published'],
        ]);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully!');
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.create', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_published' => ['required', 'boolean'],
        ]);

        $previousImage = $announcement->image;
        $imagePath = $previousImage;
        $imageFile = $request->file('image');

        if ($imageFile instanceof UploadedFile) {
            $imagePath = $imageFile->store('announcements', 'public');

            if ($imagePath === false) {
                return back()
                    ->withInput()
                    ->withErrors(['image' => 'The image could not be saved. Please try again.']);
            }
        }

        $announcement->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'image' => $imagePath,
            'is_published' => $validated['is_published'],
        ]);

        if ($imagePath !== $previousImage) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully!');
    }

    private function deleteUploadedImage(?string $imagePath): void
    {
        if ($imagePath === null || ! str_starts_with($imagePath, 'announcements/')) {
            return;
        }

        if (! Storage::disk('public')->delete($imagePath)) {
            Log::warning('Unable to delete an announcement image.', [
                'path' => $imagePath,
            ]);
        }
    }
}
