<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScannerLink extends Model
{
    use HasFactory;
    protected $fillable = ['event_id','admin_id','token_hash','expires_at','is_active','last_used_at'];
    protected function casts(): array { return ['expires_at'=>'datetime','last_used_at'=>'datetime','is_active'=>'boolean']; }

    public function event() { return $this->belongsTo(Event::class); }
    public function admin() { return $this->belongsTo(Admin::class); }
    public function checkIns() { return $this->hasMany(CheckIn::class); }
}
