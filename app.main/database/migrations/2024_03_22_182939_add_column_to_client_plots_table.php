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
        Schema::table('client_plots', function (Blueprint $table) {
            $table->tinyInteger('is_fully_paid')->default(0)->after('plot_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_plots', function (Blueprint $table) {
            $table->dropColumn('is_fully_paid');
        });
    }
};
