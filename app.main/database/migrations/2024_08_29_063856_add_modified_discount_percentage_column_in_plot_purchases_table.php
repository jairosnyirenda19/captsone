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
            DB::statement("ALTER TABLE plot_purchases ADD discount_percentage DOUBLE(8, 2) AS (
                CASE 
                    WHEN total_amount > 0 THEN (discount_amount / total_amount) * 100
                    ELSE 0
                END
            ) after `discount_amount`");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plot_purchases', function (Blueprint $table) {
            $table->dropColumn('discount_percentage');
        });
    }
};
