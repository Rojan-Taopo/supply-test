<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_measurement', function (Blueprint $table) {
            $table->increments('id');
            $table->string('unit_measurement', 50);
        });

        DB::statement("ALTER TABLE `unit_measurement` COMMENT 'For creating new U/M'");
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_measurement');
    }
};