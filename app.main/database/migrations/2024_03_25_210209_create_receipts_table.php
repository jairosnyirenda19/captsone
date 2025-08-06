<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('receipts', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->bigInteger('payment_id')->unsigned()->nullable();
            $table->string('serial_no');
            $table->integer('sequence');
            $table->double('paid_amount')->default(0);
            $table->string('receipt');
            $table->timestamps();

            $table->foreign('payment_id')->references('id')->on('payments')->onUpdate('cascade')->onDelete('set null');   
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receipts');
    }
};
