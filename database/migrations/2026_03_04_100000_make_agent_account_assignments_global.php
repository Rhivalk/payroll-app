<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Drop and recreate without period_id (global assignments)
        Schema::drop('agent_account_assignments');

        Schema::create('agent_account_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::drop('agent_account_assignments');

        Schema::create('agent_account_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agent_id')->constrained()->onDelete('cascade');
            $table->foreignId('account_id')->constrained()->onDelete('cascade');
            $table->foreignId('period_id')->constrained()->onDelete('cascade');
            $table->unique(['account_id', 'period_id']);
            $table->timestamps();
        });
    }
};
