<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("
            CREATE VIEW vw_vehicle_model AS
            SELECT
            a.*,
            b.vehicle_merk
            FROM ms_vehicle_model a
            LEFT JOIN ms_vehicle_merk b on a.vehicle_merk_id = b.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_vehicle_model");
    }
};
