<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    use HasFactory;

    private const CATEGORY_NAMES = [
        'REGULAR' => 'CATEGORY 1',
        'REGULER' => 'CATEGORY 1',
        'CATEGORY 1' => 'CATEGORY 1',
        'VIP' => 'CATEGORY 2',
        'CATEGORY 2' => 'CATEGORY 2',
        'VVIP' => 'CATEGORY 3',
        'CATEGORY 3' => 'CATEGORY 3',
    ];

    protected $fillable = ['event_id', 'name', 'seat_prefix', 'description', 'quota', 'sold', 'sales_start', 'sales_end', 'is_active'];

    public function getNameAttribute(string $value): string
    {
        return self::CATEGORY_NAMES[strtoupper(trim($value))] ?? $value;
    }

    public function setNameAttribute(string $value): void
    {
        $normalized = strtoupper(trim($value));
        $this->attributes['name'] = self::CATEGORY_NAMES[$normalized] ?? $value;
    }

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sales_start' => 'datetime', 'sales_end' => 'datetime'];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }

    public function getRemainingAttribute(): int
    {
        return max(0, $this->quota - $this->sold);
    }
}
