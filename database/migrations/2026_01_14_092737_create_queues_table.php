<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->enum('department', [
                'Triage', 
                'Pharmacy', 
                'Resident on Duty', 
                'Pediatrician', 
                'Internal Medicine', 
                'Animal Bite', 
                'Laboratory', 
                'X-ray', 
                'Billing'
            ]);
            $table->integer('queue_number');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('queues');
    }
};
