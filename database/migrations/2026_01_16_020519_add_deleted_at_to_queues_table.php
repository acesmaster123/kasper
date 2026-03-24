<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddDeletedAtToQueuesTable extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('queues', function (Blueprint $table) {
        $table->softDeletes(); // Adds deleted_at column
    });
}

public function down()
{
    Schema::table('queues', function (Blueprint $table) {
        $table->dropSoftDeletes();
    });
}
}