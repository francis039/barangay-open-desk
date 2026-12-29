<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminAnnouncementManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_announcement_without_replacing_its_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/current.jpg', 'current image');

        $admin = $this->createAdmin();
        $announcement = $this->createAnnouncement('Original Announcement', 'announcements/current.jpg');

        $this->actingAs($admin, 'admin')
            ->get(route('admin.announcements.index'))
            ->assertOk()
            ->assertSee(route('admin.announcements.edit', $announcement));

        $this->get(route('admin.announcements.edit', $announcement))
            ->assertOk()
            ->assertSee('Edit Announcement')
            ->assertSee('Original Announcement')
            ->assertSee('Leave blank to keep the current image.');

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Updated Announcement',
            'category' => 'Public Notice',
            'description' => 'Updated announcement details.',
            'is_published' => '0',
        ])
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Updated Announcement',
            'category' => 'Public Notice',
            'description' => 'Updated announcement details.',
            'image' => 'announcements/current.jpg',
            'is_published' => false,
        ]);
        Storage::disk('public')->assertExists('announcements/current.jpg');
    }

    public function test_admin_can_replace_an_announcement_image(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/current.jpg', 'current image');

        $admin = $this->createAdmin();
        $announcement = $this->createAnnouncement('Announcement With Image', 'announcements/current.jpg');

        $this->actingAs($admin, 'admin')
            ->put(route('admin.announcements.update', $announcement), [
                'title' => 'Announcement With Replacement Image',
                'category' => 'Community Activity',
                'description' => 'The announcement now has a replacement image.',
                'is_published' => '1',
                'image' => UploadedFile::fake()->image('replacement.jpg'),
            ])
            ->assertRedirect(route('admin.announcements.index'))
            ->assertSessionHas('success');

        $announcement->refresh();

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'image' => $announcement->image,
        ]);
        Storage::disk('public')->assertMissing('announcements/current.jpg');
        Storage::disk('public')->assertExists($announcement->image);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Announcement With Replacement Image');
    }

    public function test_invalid_replacement_image_does_not_update_the_announcement(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('announcements/current.jpg', 'current image');

        $admin = $this->createAdmin();
        $announcement = $this->createAnnouncement('Original Announcement', 'announcements/current.jpg');

        $this->actingAs($admin, 'admin')
            ->put(route('admin.announcements.update', $announcement), [
                'title' => 'Changed Announcement',
                'category' => 'Public Notice',
                'description' => 'This update must not be saved.',
                'is_published' => '1',
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ])
            ->assertInvalid(['image']);

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Original Announcement',
            'image' => 'announcements/current.jpg',
        ]);
        Storage::disk('public')->assertExists('announcements/current.jpg');
    }

    public function test_guest_cannot_edit_or_update_announcements(): void
    {
        $announcement = $this->createAnnouncement('Protected Announcement');

        $this->get(route('admin.announcements.edit', $announcement))
            ->assertRedirect(route('admin.login'));

        $this->put(route('admin.announcements.update', $announcement), [
            'title' => 'Changed By Guest',
            'category' => 'Public Notice',
            'description' => 'This update must not be saved.',
            'is_published' => '0',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseHas('announcements', [
            'id' => $announcement->id,
            'title' => 'Protected Announcement',
            'is_published' => true,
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

    private function createAnnouncement(string $title, ?string $image = null): Announcement
    {
        return Announcement::create([
            'title' => $title,
            'category' => 'Community Activity',
            'description' => 'Announcement details.',
            'image' => $image,
            'is_published' => true,
        ]);
    }
}
