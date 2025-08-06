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
            $table->decimal('discount_percentage', 5, 2)->unsigned()->default(0.00)->after('client_id');
            $table->double('total_amount')->unsigned()->default(0)->after('discount_percentage');
            $table->double('total_amount_payable')->virtualAs('total_amount - (total_amount * (discount_percentage / 100))')->after('total_amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('plot_purchases', function (Blueprint $table) {
            $table->dropColumn('discount_percentage');
            $table->dropColumn('total_amount');
            $table->dropColumn('total_amount_payable');
        });
    }
};
