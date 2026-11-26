<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    use HasFactory;
    protected $fillable = ['ticket_id','scanner_link_id','checked_in_at','device','ip_address'];
    protected function casts(): array { return ['checked_in_at'=>'datetime']; }

    public function ticket() { return $this->belongsTo(Ticket::class); }
    public function scannerLink() { return $this->belongsTo(ScannerLink::class); }
}
