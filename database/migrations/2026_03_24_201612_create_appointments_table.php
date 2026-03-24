<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAppointmentsTable extends Migration
{
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name');
            $table->string('queue_number')->nullable();
            $table->string('department');
            $table->dateTime('appointment_time');
            $table->string('status')->default('scheduled');
            $table->string('contact_number')->nullable();
            $table->string('email')->nullable();
            $table->text('notes')->nullable();
            $table->boolean('is_mobile')->default(true);
            $table->string('source')->default('mobile');
            $table->unsignedBigInteger('patient_id')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('appointments');
    }
}