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
        Schema::table('service_rendered', function (Blueprint $table) {
            $table->double('total_amount')->default(0)->after('client_id');
            $table->double('discount_amount')->default(0)->after('total_amount');
            // calculate discount percentage automatically
            $table->double('discount_percentage')->virtualAs('discount_amount / total_amount * 100')->after('discount_amount');
            $table->double('total_amount_payable')->virtualAs('total_amount - discount_amount')->after('total_amount');
            $table->tinyInteger('is_fully_paid')->default(0)->after('total_amount_payable');
            $table->date('date')->after('is_fully_paid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('service_rendered', function (Blueprint $table) {
            //
        });
    }
};
