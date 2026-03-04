<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_period_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->foreignId('period_id')->constrained()->onDelete('cascade');
            $table->integer('koperasi')->default(0);
            $table->integer('olahraga')->default(0);
            $table->integer('telat')->default(0);
            $table->integer('off')->default(0);
            $table->integer('tanpa_keterangan')->default(0);
            $table->timestamps();

            $table->unique(['agent_id', 'period_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_period_settings');
    }
};
