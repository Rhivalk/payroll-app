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
    Schema::create('periods', function (Blueprint $table) {
        $table->id();
        $table->integer('month');
        $table->integer('year');
        $table->date('start_date');
        $table->date('end_date');
        $table->date('pay_date');
        $table->enum('status', ['draft', 'processed', 'closed'])->default('draft');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('periods');
    }
};
