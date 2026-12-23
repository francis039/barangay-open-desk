<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Official;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminOfficialManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_official_and_profile_appears_on_homepage(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $this->actingAs($admin, 'admin')
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Manage Officials');

        $this->get(route('admin.officials.index'))
            ->assertOk()
            ->assertSee('Add Official');

        $this->get(route('admin.officials.create'))
            ->assertOk()
            ->assertSee('Add Official Profile');

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.officials.store'), [
                'name' => 'Mira Dela Cruz',
                'position' => 'Punong Barangay',
                'image' => UploadedFile::fake()->image('official.jpg'),
            ]);

        $response->assertRedirect(route('admin.officials.index'))
            ->assertSessionHas('success');

        $official = Official::query()->where('name', 'Mira Dela Cruz')->firstOrFail();

        $this->assertDatabaseHas('officials', [
            'id' => $official->id,
            'position' => 'Punong Barangay',
        ]);
        Storage::disk('public')->assertExists(substr($official->image, strlen('storage/')));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Mira Dela Cruz')
            ->assertSee('Punong Barangay');
    }

    public function test_admin_can_update_and_delete_official_and_remove_uploaded_photos(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('officials/old.jpg', 'old photo');
        $admin = $this->createAdmin();
        $official = Official::factory()->create([
            'image' => 'storage/officials/old.jpg',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.officials.edit', $official))
            ->assertOk()
            ->assertSee('Edit Official Profile');

        $response = $this->actingAs($admin, 'admin')
            ->put(route('admin.officials.update', $official), [
                'name' => 'Updated Official',
                'position' => 'Barangay Treasurer',
                'image' => UploadedFile::fake()->image('replacement.png'),
            ]);

        $response->assertRedirect(route('admin.officials.index'))
            ->assertSessionHas('success');

        $official->refresh();
        $this->assertDatabaseHas('officials', [
            'id' => $official->id,
            'name' => 'Updated Official',
            'position' => 'Barangay Treasurer',
            'image' => $official->image,
        ]);
        Storage::disk('public')->assertMissing('officials/old.jpg');
        Storage::disk('public')->assertExists(substr($official->image, strlen('storage/')));

        $this->delete(route('admin.officials.destroy', $official))
            ->assertRedirect(route('admin.officials.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('officials', ['id' => $official->id]);
        Storage::disk('public')->assertMissing(substr($official->image, strlen('storage/')));
    }

    public function test_guest_cannot_manage_officials(): void
    {
        $this->get(route('admin.officials.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_invalid_official_image_is_rejected_without_creating_a_profile(): void
    {
        Storage::fake('public');
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin, 'admin')
            ->post(route('admin.officials.store'), [
                'name' => 'Rejected Official',
                'position' => 'Barangay Kagawad',
                'image' => UploadedFile::fake()->create('not-an-image.txt', 10, 'text/plain'),
            ]);

        $response->assertInvalid(['image']);
        $this->assertDatabaseMissing('officials', ['name' => 'Rejected Official']);
        Storage::disk('public')->assertEmpty();
    }

    public function test_official_profile_content_is_escaped_on_homepage(): void
    {
        Official::factory()->create([
            'name' => '<script>alert(1)</script>',
            'position' => '<img src=x onerror=alert(1)>',
        ]);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('&lt;img src=x onerror=alert(1)&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false);
    }

    private function createAdmin(): Admin
    {
        return Admin::create([
            'name' => 'Test Admin',
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);
    }
}
