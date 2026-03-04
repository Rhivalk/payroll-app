<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite does not support ALTER COLUMN, so we recreate the table
        DB::statement('CREATE TABLE threshold_settings_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            period_id INTEGER NULL,
            min_hours INTEGER NOT NULL DEFAULT 240,
            min_apm DECIMAL(5,2) NOT NULL DEFAULT 4.00,
            min_tpa DECIMAL(5,2) NOT NULL DEFAULT 25.00,
            min_rlv DECIMAL(5,2) NOT NULL DEFAULT 55.00,
            max_mst DECIMAL(5,2) NOT NULL DEFAULT 15.00,
            max_rate INTEGER NOT NULL DEFAULT 8000,
            min_rate INTEGER NOT NULL DEFAULT 3000,
            penalty_per_category INTEGER NOT NULL DEFAULT 1000,
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (period_id) REFERENCES periods(id) ON DELETE CASCADE
        )');

        DB::statement('INSERT INTO threshold_settings_new SELECT * FROM threshold_settings');
        DB::statement('DROP TABLE threshold_settings');
        DB::statement('ALTER TABLE threshold_settings_new RENAME TO threshold_settings');
    }

    public function down(): void
    {
        DB::statement('CREATE TABLE threshold_settings_new (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            period_id INTEGER NOT NULL,
            min_hours INTEGER NOT NULL DEFAULT 240,
            min_apm DECIMAL(5,2) NOT NULL DEFAULT 4.00,
            min_tpa DECIMAL(5,2) NOT NULL DEFAULT 25.00,
            min_rlv DECIMAL(5,2) NOT NULL DEFAULT 55.00,
            max_mst DECIMAL(5,2) NOT NULL DEFAULT 15.00,
            max_rate INTEGER NOT NULL DEFAULT 8000,
            min_rate INTEGER NOT NULL DEFAULT 3000,
            penalty_per_category INTEGER NOT NULL DEFAULT 1000,
            created_at DATETIME,
            updated_at DATETIME,
            FOREIGN KEY (period_id) REFERENCES periods(id) ON DELETE CASCADE
        )');

        DB::statement('INSERT INTO threshold_settings_new SELECT * FROM threshold_settings WHERE period_id IS NOT NULL');
        DB::statement('DROP TABLE threshold_settings');
        DB::statement('ALTER TABLE threshold_settings_new RENAME TO threshold_settings');
    }
};
