<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('attendee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->string('status')->default('active');
            $table->timestamps();
            $table->index(['event_id', 'status', 'created_at']);
        });

        Schema::table('ticket_categories', function (Blueprint $table) {
            $table->string('seat_prefix', 1)->nullable()->after('name');
            $table->dropColumn('price');
        });

        DB::table('orders')->orderBy('id')->chunk(200, function ($orders) {
            foreach ($orders as $order) {
                DB::table('registrations')->insert([
                    'id' => $order->id,
                    'code' => $order->code,
                    'attendee_id' => $order->attendee_id,
                    'event_id' => $order->event_id,
                    'ticket_category_id' => $order->ticket_category_id,
                    'quantity' => $order->quantity,
                    'status' => $order->status === 'cancelled' ? 'cancelled' : 'active',
                    'created_at' => $order->created_at,
                    'updated_at' => $order->updated_at,
                ]);
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('registration_id')->nullable()->after('qr_token')->constrained()->cascadeOnDelete();
            $table->foreignId('attendee_id')->nullable()->after('registration_id')->constrained()->cascadeOnDelete();
            $table->string('seat_number')->nullable()->after('ticket_category_id');
        });

        DB::table('tickets')
            ->join('orders', 'tickets.order_id', '=', 'orders.id')
            ->select('tickets.id as ticket_id', 'tickets.ticket_category_id', 'tickets.status as ticket_status', 'orders.id as order_id', 'orders.attendee_id', 'orders.status as order_status')
            ->orderBy('tickets.id')
            ->chunk(200, function ($tickets) {
                foreach ($tickets as $ticket) {
                    DB::table('tickets')->where('id', $ticket->ticket_id)->update([
                        'registration_id' => $ticket->order_id,
                        'attendee_id' => $ticket->attendee_id,
                        'status' => $ticket->order_status === 'cancelled' ? 'cancelled' : $ticket->ticket_status,
                    ]);
                }
            });

        foreach (DB::table('events')->orderBy('id')->get() as $event) {
            $categories = DB::table('ticket_categories')->where('event_id', $event->id)->orderBy('id')->get();

            for ($index = 0; $index < 3; $index++) {
                if (isset($categories[$index])) {
                    $category = $categories[$index];
                    DB::table('ticket_categories')->where('id', $category->id)->update([
                        'name' => 'Category '.($index + 1),
                        'seat_prefix' => chr(65 + $index),
                        'is_active' => true,
                    ]);

                    continue;
                }

                DB::table('ticket_categories')->insert([
                    'event_id' => $event->id,
                    'name' => 'Category '.($index + 1),
                    'seat_prefix' => chr(65 + $index),
                    'description' => null,
                    'quota' => [100, 150, 200][$index],
                    'sold' => 0,
                    'sales_start' => null,
                    'sales_end' => null,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            foreach ($categories->slice(3)->values() as $index => $category) {
                DB::table('ticket_categories')->where('id', $category->id)->update([
                    'is_active' => false,
                    'seat_prefix' => chr(68 + $index),
                ]);
            }
        }

        foreach (DB::table('ticket_categories')->orderBy('id')->get() as $category) {
            $seat = 1;
            DB::table('tickets')
                ->where('ticket_category_id', $category->id)
                ->whereIn('status', ['active', 'used'])
                ->orderBy('id')
                ->chunk(200, function ($tickets) use ($category, &$seat) {
                    foreach ($tickets as $ticket) {
                        DB::table('tickets')->where('id', $ticket->id)->update([
                            'seat_number' => $category->seat_prefix.sprintf('%03d', $seat++),
                        ]);
                    }
                });

            DB::table('ticket_categories')->where('id', $category->id)->update([
                'sold' => DB::table('tickets')->where('ticket_category_id', $category->id)->whereIn('status', ['active', 'used'])->count(),
            ]);
        }

        Schema::table('tickets', function (Blueprint $table) {
            $table->dropConstrainedForeignId('order_id');
        });
        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('registration_id')->nullable(false)->change();
            $table->foreignId('attendee_id')->nullable(false)->change();
            $table->unique(['ticket_category_id', 'seat_number']);
            $table->index(['ticket_category_id', 'status']);
        });
        Schema::table('ticket_categories', function (Blueprint $table) {
            $table->string('seat_prefix', 1)->nullable(false)->change();
            $table->unique(['event_id', 'seat_prefix']);
        });

        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
    }

    public function down(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->foreignId('attendee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->restrictOnDelete();
            $table->unsignedInteger('quantity');
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'failed', 'expired', 'cancelled'])->default('pending');
            $table->timestamps();
            $table->index(['event_id', 'status', 'created_at']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->default('simulation');
            $table->string('method')->nullable();
            $table->string('reference')->nullable()->unique();
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('status', ['pending', 'paid', 'failed', 'expired'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['order_id', 'status']);
        });

        DB::table('registrations')->orderBy('id')->chunk(200, function ($registrations) {
            foreach ($registrations as $registration) {
                DB::table('orders')->insert([
                    'id' => $registration->id,
                    'code' => $registration->code,
                    'attendee_id' => $registration->attendee_id,
                    'event_id' => $registration->event_id,
                    'ticket_category_id' => $registration->ticket_category_id,
                    'quantity' => $registration->quantity,
                    'total_amount' => 0,
                    'status' => $registration->status === 'cancelled' ? 'cancelled' : 'paid',
                    'created_at' => $registration->created_at,
                    'updated_at' => $registration->updated_at,
                ]);
                DB::table('payments')->insert([
                    'order_id' => $registration->id,
                    'provider' => 'free-registration',
                    'method' => 'Gratis',
                    'amount' => 0,
                    'status' => $registration->status === 'cancelled' ? 'failed' : 'paid',
                    'paid_at' => $registration->created_at,
                    'created_at' => $registration->created_at,
                    'updated_at' => $registration->updated_at,
                ]);
            }
        });

        Schema::table('tickets', function (Blueprint $table) {
            $table->foreignId('order_id')->nullable()->after('qr_token')->constrained()->cascadeOnDelete();
        });
        DB::table('tickets')->update(['order_id' => DB::raw('registration_id')]);
        Schema::table('tickets', function (Blueprint $table) {
            $table->dropUnique(['ticket_category_id', 'seat_number']);
            $table->dropConstrainedForeignId('registration_id');
            $table->dropConstrainedForeignId('attendee_id');
            $table->dropColumn('seat_number');
        });
        Schema::table('ticket_categories', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'seat_prefix']);
            $table->decimal('price', 12, 2)->default(0)->after('name');
            $table->dropColumn('seat_prefix');
        });
        Schema::dropIfExists('registrations');
    }
};
