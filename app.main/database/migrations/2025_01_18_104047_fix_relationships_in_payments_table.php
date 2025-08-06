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
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('service_rendered_id')->nullable()->after('uuid')->constrained('service_rendered')->cascadeOnUpdate()->nullOnDelete();
            $table->dropConstrainedForeignId('client_id');
            $table->dropConstrainedForeignId('payment_type_id');

            //rename column name
            $table->renameColumn('is_for_client', 'is_installment');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            //
        });
    }
};
