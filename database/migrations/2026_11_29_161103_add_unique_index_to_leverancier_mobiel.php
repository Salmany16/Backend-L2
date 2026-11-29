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
        Schema::table('Leverancier', function (Blueprint $table) {
            $table->unique('Mobiel', 'leverancier_mobiel_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('Leverancier', function (Blueprint $table) {
            $table->dropUnique('leverancier_mobiel_unique');
        });
    }
};
