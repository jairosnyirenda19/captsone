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
            $table->bigInteger('plot_purchase_id')->unsigned()->nullable()->after('plot_id');
            $table->foreign('plot_purchase_id')->references('id')->on('plot_purchases')->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('client_plots', function (Blueprint $table) {
            $table->dropConstrainedForeignId('plot_purchase_id');
            $table->dropColumn('plot_purchase_id');
        });
    }
};
