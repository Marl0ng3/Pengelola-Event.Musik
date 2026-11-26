<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['A' => 'CATEGORY 1', 'B' => 'CATEGORY 2', 'C' => 'CATEGORY 3'] as $prefix => $name) {
            DB::table('ticket_categories')
                ->where('seat_prefix', $prefix)
                ->update(['name' => $name]);
        }
    }

    public function down(): void {}
};
