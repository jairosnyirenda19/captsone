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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->bigInteger('site_id')->unsigned()->nullable();
            $table->string('national_id')->nullable()->unique();
            $table->string('name');
            $table->string('email')->unique()->nullable();
            $table->string('contact')->unique()->nullable();
            $table->string('address')->nullable();
            $table->string('residential_area');
            $table->double('amount')->default(0);

            $table->timestamps();

            $table->foreign('site_id')->references('id')->on('sites')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
