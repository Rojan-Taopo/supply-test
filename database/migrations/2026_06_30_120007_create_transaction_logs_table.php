<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_logs', function (Blueprint $table) {
            $table->increments('id');
            $table->string('transaction_no', 50);
            $table->unsignedInteger('supply_batch_id');
            $table->enum('transaction_type', ['Stock In', 'Stock Out']);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('issued_to')->comment('fk, ref on staff');
            $table->unsignedInteger('issued_by')->comment('fk, ref on staff');
            $table->string('remarks', 50)->nullable()->default(null);
            $table->unsignedInteger('created_by')->comment('fk, ref on user');
            $table->timestamp('created_at');
            $table->timestamp('updated_at')->nullable();
            $table->softDeletes();

            $table->unique('transaction_no');
            $table->index('supply_batch_id', 'FK_transaction_logs_supply_batch');

            $table->foreign('supply_batch_id', 'FK_transaction_logs_supply_batch')
                ->references('id')->on('supply_batch')
                ->onUpdate('no action')->onDelete('no action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_logs');
    }
};