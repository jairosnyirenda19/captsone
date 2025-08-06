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
            $table->text('gis_file')->after('longitude')
                ->nullable()
                ->default(null);
            $table->dropColumn('geometry');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sites', function (Blueprint $table) {
            $table->json('geometry')->after('longitude')
            ->nullable()
            ->default(null);
            $table->dropColumn('gis_file');
        });
    }
};
