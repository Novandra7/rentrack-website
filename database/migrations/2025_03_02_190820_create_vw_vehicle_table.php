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
            CREATE VIEW vw_vehicle AS
            SELECT
            a.*,
            b.fuel_type,
            c.vehicle_type,
            d.vehicle_merk, d.vehicle_model,
            e.vendor_name
            FROM ms_vehicle a
            LEFT JOIN ms_fuel_type b on a.fuel_type_id = b.id
            LEFT JOIN ms_vehicle_type c on a.vehicle_type_id = c.id
            LEFT JOIN vw_vehicle_model d on a.vehicle_model_id = d.id
            LEFT JOIN ms_vendor e on a.vendor_id = e.id
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_vehicle");
    }
};
