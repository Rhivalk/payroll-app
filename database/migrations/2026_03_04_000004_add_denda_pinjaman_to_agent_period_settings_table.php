<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_period_settings', function (Blueprint $table) {
            $table->bigInteger('denda')->default(0)->after('tanpa_keterangan');
            $table->bigInteger('pinjaman')->default(0)->after('denda');
        });
    }

    public function down(): void
    {
        Schema::table('agent_period_settings', function (Blueprint $table) {
            $table->dropColumn(['denda', 'pinjaman']);
        });
    }
};
