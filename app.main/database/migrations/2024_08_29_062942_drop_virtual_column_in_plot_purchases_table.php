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
        Schema::table('plot_purchases', function (Blueprint $table) {
            $table->dropColumn('total_amount_payable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plot_purchases', function (Blueprint $table) {
            $table->double('total_amount_payable')
                ->virtualAs('total_amount - (total_amount * (discount_percentage / 100))')
                ->after('total_amount');
        });
    }
};
