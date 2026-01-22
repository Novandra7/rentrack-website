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
        Schema::create('ms_vehicle', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('fuel_type_id')->index();
            $table->string('vehicle_type_id')->index();
            $table->string('vehicle_model_id')->index();
            $table->string('vendor_id')->index();
            $table->string('manufacture_year')->index();
            $table->string('license_plate', length: 15)->index();
            $table->string('vehicle_company_number')->index();
            $table->string('created_by')->index()->nullable();
            $table->string('updated_by')->index()->nullable();
            $table->string('deleted_by')->index()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ms_vehicle');
    }
};
