<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('agent_account_assignments', function (Blueprint $table) {
            $table->unique(['account_id', 'period_id']);
        });
    }

    public function down(): void
    {
        Schema::table('agent_account_assignments', function (Blueprint $table) {
            $table->dropUnique(['account_id', 'period_id']);
        });
    }
};
