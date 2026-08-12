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
        Schema::table('wnas', function (Blueprint $table) {
            $table->text('kasus')->nullable()->after('tempat_tinggal');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wnas', function (Blueprint $table) {
            $table->dropColumn('kasus');
        });
    }
};
