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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->bigInteger('client_plot_id')->unsigned()->nullable();
            $table->double('amount')->default(0);
            $table->double('balance')->default(0);
            $table->bigInteger('received_by_id')->unsigned()->nullable();
            $table->timestamps();

            $table->foreign('client_plot_id')->references('id')->on('client_plots')->onUpdate('cascade')->onDelete('set null');   
            $table->foreign('received_by_id')->references('id')->on('users')->onUpdate('cascade')->onDelete('set null');       
       
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
