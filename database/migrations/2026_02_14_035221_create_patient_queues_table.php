<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_queues', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('department', 50);
            $table->integer('queue_number'); // numeric queue
            $table->integer('age')->nullable();
            $table->string('gender', 1)->nullable(); // M, F, O
            $table->string('case_details', 500)->nullable();
            $table->timestamps();
            $table->softDeletes(); // if you want deleted_at support
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_queues');
    }
};
