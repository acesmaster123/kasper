<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_counters', function (Blueprint $table) {
            $table->id();
            $table->string('counter_name')->unique();
            $table->integer('last_number')->default(0);
            $table->timestamps();
        });

        // Insert the initial counter
        DB::table('queue_counters')->insert([
            'counter_name' => 'global_queue',
            'last_number' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_counters');
    }
};