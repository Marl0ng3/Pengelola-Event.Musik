<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('check_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('scanner_link_id')->nullable()->constrained('scanner_links')->nullOnDelete();
            $table->timestamp('checked_in_at');
            $table->string('device')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->index('checked_in_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('check_ins');
    }
};
