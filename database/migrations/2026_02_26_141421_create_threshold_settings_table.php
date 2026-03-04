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
    Schema::create('threshold_settings', function (Blueprint $table) {
        $table->id();

        $table->foreignId('period_id')->constrained()->onDelete('cascade');

        $table->integer('min_hours');
        $table->decimal('min_apm', 5, 2);
        $table->decimal('min_tpa', 5, 2);
        $table->decimal('min_rlv', 5, 2);
        $table->decimal('max_mst', 5, 2);

        $table->integer('max_rate')->default(8000);
        $table->integer('min_rate')->default(3000);
        $table->integer('penalty_per_category')->default(1000);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('threshold_settings');
    }
};
