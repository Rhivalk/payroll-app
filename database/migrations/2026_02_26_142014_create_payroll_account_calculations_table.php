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
    Schema::create('payroll_account_calculations', function (Blueprint $table) {
        $table->id();

        $table->foreignId('agent_id')->constrained()->onDelete('cascade');
        $table->foreignId('account_id')->constrained()->onDelete('cascade');
        $table->foreignId('period_id')->constrained()->onDelete('cascade');

        $table->integer('kategori_lulus');
        $table->integer('rate_per_hour');
        $table->integer('total_hours');
        $table->bigInteger('total_gaji');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_account_calculations');
    }
};
