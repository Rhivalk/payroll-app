<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_period_settings', function (Blueprint $table) {
            $table->integer('lemburan')->default(0)->after('pinjaman');
        });
    }

    public function down(): void
    {
        Schema::table('agent_period_settings', function (Blueprint $table) {
            $table->dropColumn('lemburan');
        });
    }
};
