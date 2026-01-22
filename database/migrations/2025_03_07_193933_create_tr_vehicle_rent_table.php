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
        Schema::create('tr_vehicle_rent', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('spk_number')->index();
            $table->string('vehicle_id')->index();
            $table->string('location_id')->index();
            $table->string('user_work_unit_id')->index();
            $table->date('start_rent');
            $table->date('end_rent')->nullable();
            $table->decimal('rent_price', total: 15, places: 3)->nullable();
            $table->text('note')->nullable();
            $table->string('rent_status');
            $table->string('created_by')->index()->nullable();
            $table->string('updated_by')->index()->nullable();
            $table->string('deleted_by')->index()->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->string('previous_contract_id')->nullable();
            $table->foreign('previous_contract_id')
                ->references('id')
                ->on('tr_vehicle_rent')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tr_vehicle_rent');
    }
};
