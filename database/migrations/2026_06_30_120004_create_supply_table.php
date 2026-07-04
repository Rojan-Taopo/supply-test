<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Eloquent\SoftDeletes;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supply', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category');
            $table->string('name', 50);
            $table->unsignedInteger('brand_id')->comment('fk, ref in master list');
            $table->unsignedInteger('unit_id');
            $table->string('description', 50)->nullable()->default(null);
            $table->enum('has_expiration_date', ['Y', 'N']);
            $table->unsignedInteger('created_by')->comment('fk, ref in master list');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes(); // creates a nullable `deleted_at` TIMESTAMP column

            $table->index('category', 'FK_supply_categories');
            $table->index('unit_id', 'FK_supply_unit_measurement');

            $table->foreign('category', 'FK_supply_categories')
                ->references('id')->on('categories')
                ->onUpdate('no action')->onDelete('no action');

            $table->foreign('unit_id', 'FK_supply_unit_measurement')
                ->references('id')->on('unit_measurement')
                ->onUpdate('no action')->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supply');
    }
};