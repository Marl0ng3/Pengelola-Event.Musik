<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = ['code', 'qr_token', 'registration_id', 'attendee_id', 'event_id', 'ticket_category_id', 'seat_number', 'status', 'qr_path', 'used_at'];

    protected function casts(): array
    {
        return ['used_at' => 'datetime'];
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function attendee()
    {
        return $this->belongsTo(Attendee::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function ticketCategory()
    {
        return $this->belongsTo(TicketCategory::class);
    }

    public function checkIn()
    {
        return $this->hasOne(CheckIn::class);
    }
}
