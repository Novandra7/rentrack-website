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
            CREATE VIEW vw_vehicle_rent AS
            SELECT
            a.*,
            b.fuel_type, b.vehicle_type, b.vehicle_merk, b.vehicle_model, b.vendor_name, b.manufacture_year, b.license_plate, b.vehicle_company_number,
            c.location, c.location_detail,
            d.work_unit_code, d.work_unit_name
            FROM tr_vehicle_rent a
            LEFT JOIN vw_vehicle b on a.vehicle_id = b.id
            LEFT JOIN ms_location c on a.location_id = c.id
            LEFT JOIN ms_work_unit d on a.user_work_unit_id = d.id
            WHERE a.deleted_at IS NULL
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS vw_vehicle_rent");
    }
};
