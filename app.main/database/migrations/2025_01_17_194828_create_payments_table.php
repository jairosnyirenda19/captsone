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
            $table->uuid('uuid')->unique()->nullable();
            $table->foreignId('client_id')->nullable()->constrained('clients')->cascadeOnUpdate()->nullOnDelete();
            $table->foreignId('payment_type_id')->nullable()->constrained('payment_types')->cascadeOnUpdate()->nullOnDelete();
            $table->string('reference_no')->unique();
            $table->text('description')->nullable();
            $table->double('total_amount')->default(0);
            $table->double('amount')->default(0);
            $table->double('balance')->default(0);
            $table->date('date');
            $table->tinyInteger('is_for_client')->default(1);
            $table->foreignId('received_by_id')->nullable()->constrained(table: 'users', indexName: 'payments_received_by_id')->cascadeOnUpdate()->nullOnDelete();
            $table->timestamps();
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
