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
    Schema::create('payroll_results', function (Blueprint $table) {
        $table->id();

        $table->foreignId('agent_id')->constrained()->onDelete('cascade');
        $table->foreignId('period_id')->constrained()->onDelete('cascade');

        $table->bigInteger('total_gaji_akun');
        $table->bigInteger('lembur_total')->default(0);
        $table->bigInteger('potongan_total')->default(0);
        $table->bigInteger('gaji_bersih');

        $table->enum('status', ['draft', 'finalized'])->default('draft');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payroll_results');
    }
};
