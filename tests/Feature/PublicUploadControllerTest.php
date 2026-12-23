<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicUploadControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_uploaded_official_and_announcement_images_are_served_inline(): void
    {
        Storage::fake('public');

        $officialImage = UploadedFile::fake()->image('official.jpg');
        $announcementImage = UploadedFile::fake()->image('announcement.jpg');

        $officialPath = $officialImage->storeAs('officials', 'official.jpg', 'public');
        $announcementPath = $announcementImage->storeAs('announcements', 'announcement.jpg', 'public');

        Storage::disk('public')->assertExists($officialPath);
        Storage::disk('public')->assertExists($announcementPath);

        $officialResponse = $this->get(route('uploads.show', [
            'collection' => 'officials',
            'filename' => basename($officialPath),
        ]));

        $officialResponse->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $announcementResponse = $this->get(route('uploads.show', [
            'collection' => 'announcements',
            'filename' => basename($announcementPath),
        ]));

        $announcementResponse->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg');
    }

    public function test_homepage_uses_the_public_upload_route_for_both_image_types(): void
    {
        Official::factory()->create([
            'image' => 'storage/officials/profile.jpg',
        ]);

        Announcement::create([
            'title' => 'Community Meeting',
            'category' => 'Public Notice',
            'description' => 'A community meeting will be held this week.',
            'image' => 'announcements/meeting.jpg',
            'is_published' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('uploads.show', [
                'collection' => 'officials',
                'filename' => 'profile.jpg',
            ]), false)
            ->assertSee(route('uploads.show', [
                'collection' => 'announcements',
                'filename' => 'meeting.jpg',
            ]), false);
    }

    public function test_private_collections_and_missing_images_are_not_served(): void
    {
        Storage::fake('public');

        $this->get(route('uploads.show', [
            'collection' => 'private',
            'filename' => 'secret.jpg',
        ]))->assertNotFound();

        $this->get(route('uploads.show', [
            'collection' => 'officials',
            'filename' => 'missing.jpg',
        ]))->assertNotFound();
    }
}
