<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('ticket_categories')->update(['price' => 0]);
        DB::table('orders')->update(['total_amount' => 0]);
        DB::table('payments')->update(['amount' => 0, 'method' => 'Gratis', 'provider' => 'free-registration']);
    }

    public function down(): void
    {
        // The original paid prices cannot be reconstructed safely.
    }
};
