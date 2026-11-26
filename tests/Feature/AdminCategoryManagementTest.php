<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_category_management_has_a_separate_event_selection_page(): void
    {
        $admin = Admin::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'password',
        ]);
        $event = Event::create([
            'admin_id' => $admin->id,
            'name' => 'Konser Contoh',
            'slug' => 'konser-contoh',
            'description' => 'Deskripsi event.',
            'location' => 'Jakarta',
            'starts_at' => '2026-12-01 10:00:00',
            'status' => 'published',
        ]);

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.categories.index'));

        $response->assertOk()
            ->assertSeeText('Kelola Kategori Tiket')
            ->assertSeeText('Pilih event')
            ->assertSeeText($event->name)
            ->assertSee(route('admin.categories', $event));
    }
}
