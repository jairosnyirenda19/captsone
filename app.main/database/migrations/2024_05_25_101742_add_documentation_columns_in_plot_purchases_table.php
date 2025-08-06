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
            $table->text('offer_letter')->nullable()->after('is_fully_paid');
            $table->text('land_sale_agreement')->nullable()->after('offer_letter');
            $table->text('land_ownership')->nullable()->after('land_sale_agreement');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plot_purchases', function (Blueprint $table) {
            $table->dropColumn('offer_letter');
            $table->dropColumn('land_sale_agreement');
            $table->dropColumn('land_ownership');
        });
    }
};
