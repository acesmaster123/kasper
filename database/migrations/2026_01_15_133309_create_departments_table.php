<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->string('prefix', 3);
            $table->integer('current_queue_number')->default(0);
            $table->integer('last_queue_number')->default(0);
            $table->boolean('is_active')->default(true);
            $table->integer('average_wait_time')->default(15);
            $table->integer('max_capacity')->nullable();
            $table->integer('current_capacity')->default(0);
            $table->integer('counter_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Insert default departments
        $departments = [
            [
                'code' => 'REG',
                'name' => 'Registration',
                'display_name' => 'Registration',
                'prefix' => 'R',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'TRI',
                'name' => 'Triage',
                'display_name' => 'Triage',
                'prefix' => 'T',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'DOC',
                'name' => 'Doctor',
                'display_name' => 'Doctor Consultation',
                'prefix' => 'D',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'PHR',
                'name' => 'Pharmacy',
                'display_name' => 'Pharmacy',
                'prefix' => 'P',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'LAB',
                'name' => 'Laboratory',
                'display_name' => 'Laboratory',
                'prefix' => 'L',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'RAD',
                'name' => 'Radiology',
                'display_name' => 'Radiology',
                'prefix' => 'X',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'code' => 'BIL',
                'name' => 'Billing',
                'display_name' => 'Billing & Payment',
                'prefix' => 'B',
                'counter_number' => 1,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        DB::table('departments')->insert($departments);
    }

    public function down()
    {
        Schema::dropIfExists('departments');
    }
};