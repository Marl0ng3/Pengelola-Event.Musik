<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Event;
use App\Models\TicketCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ConcertifySeeder extends Seeder
{
    public function run(): void
    {
        $admin = Admin::updateOrCreate(
            ['email' => 'admin@concertify.local'],
            ['name' => 'Concertify Admin', 'password' => 'password']
        );

        $events = [
            ['Midnight Echoes Live', 'Gelora Bung Karno, Jakarta', 'Pop', 'Neon Aura Presents — malam penuh cahaya dan energi dengan Midnight Echoes Live.'],
            ['Electric Waves 2026', 'Puri Arena, Surabaya', 'Electronic', 'Festival elektronik terbesar dengan line-up DJ nasional dan internasional.'],
            ['Indie Sunset Festival', 'Lapangan Puputan, Bali', 'Indie', 'Nikmati musik indie sambil menyaksikan matahari terbenam di Bali.'],
        ];

        foreach ($events as $i => [$name, $location, $category, $description]) {
            $event = Event::updateOrCreate(['slug' => Str::slug($name)], [
                'admin_id' => $admin->id,
                'name' => $name,
                'description' => $description,
                'organizer' => 'Concertify Live',
                'location' => $location,
                'category' => $category,
                'starts_at' => now()->addDays(10 + ($i * 7))->setTime(19, 0),
                'ends_at' => now()->addDays(10 + ($i * 7))->setTime(22, 30),
                'status' => 'published',
            ]);

            foreach ([['Category 1', 'A', 300], ['Category 2', 'B', 100], ['Category 3', 'C', 40]] as [$name, $prefix, $quota]) {
                $ticketCategory = TicketCategory::firstOrNew([
                    'event_id' => $event->id,
                    'seat_prefix' => $prefix,
                ]);
                $ticketCategory->name = $name;

                if (! $ticketCategory->exists) {
                    $ticketCategory->description = null;
                    $ticketCategory->quota = $quota;
                    $ticketCategory->sold = 0;
                    $ticketCategory->is_active = true;
                }

                $ticketCategory->save();
            }
        }
    }
}
