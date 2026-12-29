<?php

namespace Tests\Feature;

use App\Models\Announcement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAnnouncementListingTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_shows_only_the_three_latest_announcements_and_links_to_the_full_list(): void
    {
        $this->createAnnouncement('Oldest Announcement', daysAgo: 4);
        $this->createAnnouncement('Third Latest Announcement', daysAgo: 2);
        $this->createAnnouncement('Second Latest Announcement', daysAgo: 1);
        $this->createAnnouncement('Latest Announcement');

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Latest Announcement')
            ->assertSee('Second Latest Announcement')
            ->assertSee('Third Latest Announcement')
            ->assertDontSee('Oldest Announcement')
            ->assertSee(route('announcements.index'), false);
    }

    public function test_homepage_hides_the_full_list_link_when_there_are_three_announcements(): void
    {
        $this->createAnnouncement('Announcement One');
        $this->createAnnouncement('Announcement Two');
        $this->createAnnouncement('Announcement Three');

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('View All Announcements');
    }

    public function test_public_announcements_page_shows_all_published_announcements(): void
    {
        $this->createAnnouncement('Published Announcement One');
        $this->createAnnouncement('Published Announcement Two');
        $this->createAnnouncement('Published Announcement Three');
        $this->createAnnouncement('Published Announcement Four');
        $this->createAnnouncement('Draft Announcement', isPublished: false);

        $this->get(route('announcements.index'))
            ->assertOk()
            ->assertViewIs('announcements.index')
            ->assertSee('Published Announcement One')
            ->assertSee('Published Announcement Two')
            ->assertSee('Published Announcement Three')
            ->assertSee('Published Announcement Four')
            ->assertDontSee('Draft Announcement');
    }

    public function test_public_pages_use_the_official_image_for_social_share_previews(): void
    {
        $imageUrl = asset('images/officials/pro1.jpg');

        foreach ([route('home'), route('announcements.index')] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('<meta property="og:image" content="'.$imageUrl.'">', false)
                ->assertSee('<meta name="twitter:image" content="'.$imageUrl.'">', false);
        }
    }

    private function createAnnouncement(
        string $title,
        bool $isPublished = true,
        int $daysAgo = 0,
    ): void {
        $announcement = Announcement::create([
            'title' => $title,
            'category' => 'Community Update',
            'description' => 'A community update for testing.',
            'is_published' => $isPublished,
        ]);

        $announcement->created_at = now()->subDays($daysAgo);
        $announcement->save();
    }
}
