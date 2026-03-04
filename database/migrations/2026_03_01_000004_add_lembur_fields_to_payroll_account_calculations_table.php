<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payroll_account_calculations', function (Blueprint $table) {
            $table->string('status_akun', 50)->nullable()->after('total_gaji');
            $table->integer('jam_terlembur')->default(0)->after('status_akun');
            $table->bigInteger('nominal_terlembur')->default(0)->after('jam_terlembur');
        });
    }

    public function down(): void
    {
        Schema::table('payroll_account_calculations', function (Blueprint $table) {
            $table->dropColumn(['status_akun', 'jam_terlembur', 'nominal_terlembur']);
        });
    }
};
