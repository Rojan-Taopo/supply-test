<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supply_batch', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('supply_id');
            $table->string('batch_id', 50)->default('');
            $table->integer('quantity_received');
            $table->integer('quantity_remaining')->nullable();
            $table->dateTime('expiration_date');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();

            $table->index('supply_id', 'FK_supply_batch_supply');

            $table->foreign('supply_id', 'FK_supply_batch_supply')
                ->references('id')->on('supply')
                ->onUpdate('no action')->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply_batch');
    }
};