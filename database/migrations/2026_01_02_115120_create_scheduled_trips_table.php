<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('scheduled_trips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_id')->references('id')->on('cars');
            $table->foreignId('passenger_id')->references('id')->on('users');
            $table->dateTime('start_time');
            $table->dateTime('end_time');
            $table->timestamps();
        });

        DB::statement('
            ALTER TABLE `scheduled_trips`
            ADD CONSTRAINT `chk_start_end_time`
            CHECK (`start_time` < `end_time`);
        ');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scheduled_trips');
    }
};
