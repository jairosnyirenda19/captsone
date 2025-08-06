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
        Schema::table('sites', function (Blueprint $table) {
            $table->bigInteger('traditional_authority_id')->unsigned()->nullable()->after('district_id');
            $table->foreign('traditional_authority_id')->references('id')->on('traditional_authorities')->onDelete('set null')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->dropConstrainedForeignIdFor('traditional_authority_id');
            $table->dropColumn('traditional_authority_id');
        });
    }
};
