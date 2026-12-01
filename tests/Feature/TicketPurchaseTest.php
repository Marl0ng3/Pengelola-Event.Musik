<?php

namespace Tests\Feature;

use App\Mail\RegistrationConfirmationMail;
use App\Models\Admin;
use App\Models\CheckIn;
use App\Models\Event;
use App\Models\Registration;
use App\Models\ScannerLink;
use App\Models\Ticket;
use App\Models\TicketCategory;
use Database\Seeders\ConcertifySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TicketPurchaseTest extends TestCase
{
    use RefreshDatabase;

    private Event $event;

    private TicketCategory $category;

    protected function setUp(): void
    {
        parent::setUp();

        $admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'purchase-admin@example.com',
            'password' => 'password',
        ]);
        $this->event = Event::create([
            'admin_id' => $admin->id,
            'name' => 'Purchase Test Live',
            'slug' => 'purchase-test-live',
            'description' => 'Test description',
            'organizer' => 'CONCERTIFY',
            'location' => 'Jakarta',
            'category' => 'Pop',
            'starts_at' => now()->addDays(10),
            'status' => 'published',
        ]);
        $this->category = TicketCategory::create([
            'event_id' => $this->event->id,
            'name' => 'Category 1',
            'seat_prefix' => 'A',
            'quota' => 100,
            'sold' => 0,
            'is_active' => true,
        ]);

        Storage::fake('public');
        Mail::fake();
    }

    public function test_registration_assigns_unique_seats_and_emails_each_e_ticket(): void
    {
        $this->get(route('events.show', $this->event->slug))
            ->assertOk()
            ->assertSee('Seat tersedia')
            ->assertSee('Daftar Sekarang');

        $response = $this->post(route('registrations.store', $this->event->slug), [
            'name' => 'Pengunjung Test',
            'email' => 'pengunjung@example.com',
            'phone' => '+628123456789',
            'ticket_category_id' => $this->category->id,
            'quantity' => 3,
        ]);

        $registration = Registration::firstOrFail();
        $response->assertRedirect(route('tickets.show', $registration));
        $this->assertSame(['A001', 'A002', 'A003'], $registration->tickets()->orderBy('seat_number')->pluck('seat_number')->all());
        $this->assertDatabaseCount('tickets', 3);
        $this->assertSame(3, $this->category->fresh()->sold);

        $this->get(route('tickets.show', $registration))
            ->assertOk()
            ->assertSee('CATEGORY 1')
            ->assertSee('A001')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('Unduh E-Ticket');

        $this->get(route('tickets.download', [$registration, $registration->tickets()->firstOrFail()]))
            ->assertDownload($registration->tickets()->firstOrFail()->code.'-e-ticket.html');

        Mail::assertSent(RegistrationConfirmationMail::class, function ($mail) use ($registration) {
            return $mail->hasTo($registration->attendee->email) && count($mail->attachments()) === 3;
        });
        $this->assertFalse(Schema::hasTable('payments'));
        $this->assertFalse(Schema::hasTable('orders'));
        $this->assertFalse(Schema::hasColumn('ticket_categories', 'price'));
    }

    public function test_registration_cannot_exceed_available_capacity(): void
    {
        $this->category->update(['quota' => 2]);

        $this->from(route('registrations.create', [$this->event->slug, $this->category->id]))
            ->post(route('registrations.store', $this->event->slug), [
                'name' => 'Pengunjung Test',
                'email' => 'pengunjung@example.com',
                'phone' => '08123456789',
                'ticket_category_id' => $this->category->id,
                'quantity' => 3,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('tickets', 0);
        $this->assertSame(0, $this->category->fresh()->sold);
    }

    public function test_registration_limit_is_ten_tickets_per_email_for_each_event(): void
    {
        $email = 'ticket-limit@example.com';
        $this->get(route('registrations.create', [$this->event->slug, $this->category->id]))
            ->assertOk()
            ->assertSee('Maksimal 10 tiket per email untuk satu event');

        $this->registerTickets(7, $email);
        $this->registerTickets(3, $email);

        $this->from(route('registrations.create', [$this->event->slug, $this->category->id]))
            ->post(route('registrations.store', $this->event->slug), [
                'name' => 'Pengunjung Test',
                'email' => $email,
                'phone' => '08123456789',
                'ticket_category_id' => $this->category->id,
                'quantity' => 1,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('quantity');

        $this->assertSame(10, Ticket::where('event_id', $this->event->id)->whereIn('status', ['active', 'used'])->count());
        $this->assertSame(10, $this->category->fresh()->sold);
    }

    public function test_registration_cannot_request_more_than_ten_tickets_at_once(): void
    {
        $this->from(route('registrations.create', [$this->event->slug, $this->category->id]))
            ->post(route('registrations.store', $this->event->slug), [
                'name' => 'Pengunjung Test',
                'email' => 'too-many@example.com',
                'phone' => '08123456789',
                'ticket_category_id' => $this->category->id,
                'quantity' => 11,
            ])
            ->assertRedirect()
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_check_in_is_valid_once_and_reports_category_and_seat_on_reuse(): void
    {
        $registration = $this->registerTickets(1);
        $ticket = $registration->tickets()->firstOrFail();
        $token = bin2hex(random_bytes(32));
        $link = ScannerLink::create([
            'event_id' => $this->event->id,
            'admin_id' => Admin::firstOrFail()->id,
            'token_hash' => hash('sha256', $token),
            'is_active' => true,
        ]);

        $this->postJson(route('scanner.validate', $token), ['code' => $ticket->qr_token])
            ->assertOk()
            ->assertJsonPath('code', 'VALID')
            ->assertJsonPath('data.category', 'CATEGORY 1')
            ->assertJsonPath('data.seat', 'A001');

        $this->postJson(route('scanner.validate', $token), ['code' => $ticket->qr_token])
            ->assertOk()
            ->assertJsonPath('code', 'ALREADY_USED')
            ->assertJsonPath('data.name', 'Pengunjung Test')
            ->assertJsonPath('data.seat', 'A001')
            ->assertJsonStructure(['data' => ['checked_in_at']]);

        $this->assertDatabaseCount('check_ins', 1);
        $this->actingAs(Admin::firstOrFail(), 'admin')
            ->post(route('admin.registrations.cancel', $registration))
            ->assertSessionHasErrors('registration');
        $this->assertSame('active', $registration->fresh()->status);
        $this->assertSame(1, $this->category->fresh()->sold);
    }

    public function test_generating_scanner_redirects_directly_to_scanner_page(): void
    {
        $response = $this->actingAs(Admin::firstOrFail(), 'admin')
            ->post(route('admin.scanners.generate', $this->event));

        $response->assertRedirect();
        $redirectUrl = $response->headers->get('Location');
        $token = basename(parse_url($redirectUrl, PHP_URL_PATH));

        $this->assertSame(route('scanner.show', $token), $redirectUrl);
        $this->get(route('scanner.show', $token))
            ->assertOk()
            ->assertSee($this->event->name)
            ->assertSee(route('admin.scanners'), false);
    }

    public function test_cancelling_registration_releases_seat_for_reuse(): void
    {
        $this->actingAs(Admin::firstOrFail(), 'admin');
        $registration = $this->registerTickets(1);

        $this->post(route('admin.registrations.cancel', $registration))
            ->assertRedirect();
        $this->assertSame(0, $this->category->fresh()->sold);
        $this->assertDatabaseHas('tickets', ['registration_id' => $registration->id, 'status' => 'cancelled', 'seat_number' => null]);

        $scannerToken = bin2hex(random_bytes(32));
        ScannerLink::create([
            'event_id' => $this->event->id,
            'admin_id' => Admin::firstOrFail()->id,
            'token_hash' => hash('sha256', $scannerToken),
            'is_active' => true,
        ]);
        $this->postJson(route('scanner.validate', $scannerToken), ['code' => $registration->tickets()->firstOrFail()->qr_token])
            ->assertJsonPath('code', 'CANCELLED');

        $newRegistration = $this->registerTickets(1, 'another@example.com');
        $this->assertSame('A001', $newRegistration->tickets()->value('seat_number'));
    }

    public function test_admin_can_delete_attendee_and_all_related_registrations_and_tickets(): void
    {
        $this->actingAs(Admin::firstOrFail(), 'admin');
        $registration = $this->registerTickets(2);
        $attendee = $registration->attendee;
        $secondRegistration = Registration::create([
            'code' => 'REG-SECOND-DELETE',
            'attendee_id' => $attendee->id,
            'event_id' => $this->event->id,
            'ticket_category_id' => $this->category->id,
            'quantity' => 1,
            'status' => 'active',
        ]);
        Ticket::create([
            'code' => 'TICKET-SECOND-DELETE',
            'qr_token' => str_repeat('a', 64),
            'registration_id' => $secondRegistration->id,
            'attendee_id' => $attendee->id,
            'event_id' => $this->event->id,
            'ticket_category_id' => $this->category->id,
            'seat_number' => 'A003',
            'status' => 'active',
        ]);
        $this->category->increment('sold');
        $checkedInTicket = $registration->tickets()->firstOrFail();
        $checkedInTicket->update(['status' => 'used', 'used_at' => now()]);
        CheckIn::create(['ticket_id' => $checkedInTicket->id, 'checked_in_at' => now()]);
        $otherRegistration = $this->registerTickets(1, 'other@example.com');

        $this->delete(route('admin.registrations.attendees.destroy', $attendee))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('attendees', ['id' => $attendee->id]);
        $this->assertDatabaseMissing('registrations', ['id' => $registration->id]);
        $this->assertDatabaseMissing('registrations', ['id' => $secondRegistration->id]);
        $this->assertDatabaseMissing('tickets', ['registration_id' => $registration->id]);
        $this->assertDatabaseMissing('check_ins', ['ticket_id' => $checkedInTicket->id]);
        $this->assertDatabaseHas('registrations', ['id' => $otherRegistration->id]);
        $this->assertSame(1, $this->category->fresh()->sold);
    }

    public function test_admin_registration_page_renders_registration_details_and_actions(): void
    {
        $registration = $this->registerTickets(2);

        $this->actingAs(Admin::firstOrFail(), 'admin')
            ->get(route('admin.registrations'))
            ->assertOk()
            ->assertSeeText($registration->code)
            ->assertSeeText($registration->attendee->email)
            ->assertSeeText('Batalkan')
            ->assertSeeText('Hapus Pengunjung');
    }

    public function test_admin_event_creation_starts_with_three_capacity_categories(): void
    {
        $this->actingAs(Admin::firstOrFail(), 'admin')
            ->post(route('admin.events.store'), [
                'name' => 'New Festival',
                'description' => 'New event details',
                'organizer' => 'CONCERTIFY',
                'location' => 'Main Hall',
                'category' => 'Music',
                'starts_at' => now()->addDays(30)->format('Y-m-d H:i:s'),
                'status' => 'published',
            ])
            ->assertRedirect(route('admin.events'));

        $newEvent = Event::where('name', 'New Festival')->firstOrFail();
        $categories = $newEvent->ticketCategories()->orderBy('seat_prefix')->get();
        $this->assertSame(['CATEGORY 1', 'CATEGORY 2', 'CATEGORY 3'], $categories->pluck('name')->all());
        $this->assertSame(['A', 'B', 'C'], $categories->pluck('seat_prefix')->all());
        $this->assertSame([100, 150, 200], $categories->pluck('quota')->all());
    }

    public function test_admin_can_update_capacity_and_dashboard_shows_seat_totals(): void
    {
        $admin = Admin::firstOrFail();
        $this->actingAs($admin, 'admin')
            ->patch(route('admin.categories.update', $this->category), [
                'quota' => 120,
                'is_active' => 1,
            ])
            ->assertRedirect();
        $this->assertSame(120, $this->category->fresh()->quota);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Seat Tersedia')
            ->assertSee('Seat Terisi')
            ->assertSee('Mingguan')
            ->assertSee('Bulanan')
            ->assertSee('CATEGORY 1');
        $this->get(route('admin.settings'))->assertOk()->assertSee('Email konfirmasi aktif');
    }

    public function test_event_category_cards_show_current_capacity_percentage(): void
    {
        $this->category->update(['quota' => 4, 'sold' => 1]);

        $this->get(route('events.show', $this->event->slug))
            ->assertOk()
            ->assertSee('data-seat-available>3</span>', false)
            ->assertSee('75</span>% tersedia', false);
    }

    public function test_events_without_uploaded_posters_use_different_default_photos(): void
    {
        $secondEvent = Event::create([
            'admin_id' => $this->event->admin_id,
            'name' => 'Another Live Event',
            'slug' => 'another-live-event',
            'description' => 'Another test event',
            'organizer' => 'CONCERTIFY',
            'location' => 'Surabaya',
            'category' => 'Electronic',
            'starts_at' => now()->addDays(20),
            'status' => 'published',
        ]);

        $this->assertNotSame($this->event->poster_url, $secondEvent->poster_url);
        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee($this->event->poster_url)
            ->assertSee($secondEvent->poster_url);
        $this->get(route('events.show', $this->event->slug))
            ->assertOk()
            ->assertSee($this->event->poster_url);
    }

    public function test_homepage_featured_carousel_includes_all_upcoming_events(): void
    {
        Event::create([
            'admin_id' => $this->event->admin_id,
            'name' => 'Another Live Event',
            'slug' => 'another-live-event',
            'description' => 'Another test event',
            'organizer' => 'CONCERTIFY',
            'location' => 'Surabaya',
            'category' => 'Electronic',
            'starts_at' => now()->addDays(20),
            'status' => 'published',
        ]);

        $response = $this->get(route('home'))->assertOk();

        $this->assertSame(2, substr_count($response->getContent(), 'data-event-slide href='));
        $response->assertSee('Purchase Test Live')
            ->assertSee('Another Live Event');
    }

    public function test_seat_availability_endpoint_returns_fresh_counts_after_registration(): void
    {
        $this->registerTickets(2);
        $url = route('events.availability', $this->event->slug);

        $this->getJson($url)
            ->assertOk()
            ->assertJsonPath('categories.0.available', 98)
            ->assertJsonPath('categories.0.filled', 2)
            ->assertJsonPath('categories.0.percent', 98)
            ->assertJsonPath('categories.0.registration_url', route('registrations.create', [$this->event->slug, $this->category->id]));

        $this->registerTickets(1, 'another@example.com');

        $this->getJson($url)
            ->assertOk()
            ->assertJsonPath('categories.0.available', 97)
            ->assertJsonPath('categories.0.filled', 3);

        $this->get(route('events.show', $this->event->slug))
            ->assertSee('setInterval(updateSeatAvailability, 3000)');
    }

    public function test_full_category_is_sold_out_and_cannot_open_registration(): void
    {
        $this->category->update(['quota' => 1, 'sold' => 1]);
        $registrationUrl = route('registrations.create', [$this->event->slug, $this->category->id]);

        $this->get(route('events.show', $this->event->slug))
            ->assertOk()
            ->assertSee('SOLD OUT')
            ->assertDontSee($registrationUrl);

        $this->get($registrationUrl)->assertNotFound();
    }

    public function test_concertify_seeder_uses_the_three_category_names_and_keeps_capacity_counts(): void
    {
        $this->seed(ConcertifySeeder::class);
        $seededEvent = Event::where('slug', 'midnight-echoes-live')->firstOrFail();
        $categories = $seededEvent->ticketCategories()->orderBy('seat_prefix')->get();

        $this->assertSame(['CATEGORY 1', 'CATEGORY 2', 'CATEGORY 3'], $categories->pluck('name')->all());
        $this->assertSame(['A', 'B', 'C'], $categories->pluck('seat_prefix')->all());

        $categories->first()->update(['quota' => 5, 'sold' => 2]);
        $this->seed(ConcertifySeeder::class);

        $this->assertSame(5, $categories->first()->fresh()->quota);
        $this->assertSame(2, $categories->first()->fresh()->sold);
    }

    private function registerTickets(int $quantity, string $email = 'pengunjung@example.com'): Registration
    {
        $this->post(route('registrations.store', $this->event->slug), [
            'name' => 'Pengunjung Test',
            'email' => $email,
            'phone' => '08123456789',
            'ticket_category_id' => $this->category->id,
            'quantity' => $quantity,
        ])->assertRedirect();

        return Registration::whereHas('attendee', fn ($query) => $query->where('email', $email))->latest()->firstOrFail();
    }
}
