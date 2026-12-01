<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_is_available_at_a_distinct_route(): void
    {
        $response = $this->get('/tentang-kami');

        $response->assertOk();
        $response->assertSeeText('TENTANG CONCERTIFY');
        $response->assertSeeText('Lebih dari sekadar tiket');
    }

    public function test_public_navigation_lists_event_categories_in_a_dropdown(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'navigation-admin@example.com',
            'password' => 'password',
        ]);
        Event::create([
            'admin_id' => $admin->id,
            'name' => 'Rock Test Event',
            'slug' => 'rock-test-event',
            'description' => 'Test event',
            'location' => 'Jakarta',
            'category' => 'Rock',
            'starts_at' => now()->addDays(10),
            'status' => 'published',
        ]);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSeeText('Kategori')
            ->assertSee('Rock')
            ->assertSee(route('events.index', ['category' => 'Rock']), false)
            ->assertDontSee('href="#kontak"', false);
    }
}
