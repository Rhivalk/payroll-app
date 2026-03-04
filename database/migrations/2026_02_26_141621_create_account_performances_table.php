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
    Schema::create('account_performances', function (Blueprint $table) {
        $table->id();

        $table->foreignId('account_id')->constrained()->onDelete('cascade');
        $table->foreignId('period_id')->constrained()->onDelete('cascade');

        $table->integer('total_hours');
        $table->decimal('apm', 5, 2);
        $table->decimal('tpa', 5, 2);
        $table->decimal('rlv', 5, 2);
        $table->decimal('mst', 5, 2);

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('account_performances');
    }
};
