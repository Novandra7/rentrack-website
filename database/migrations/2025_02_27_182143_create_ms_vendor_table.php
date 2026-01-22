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
        Schema::create('ms_vendor', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('vendor_name');
            $table->text('vendor_address')->nullable();
            $table->string('vendor_phone', length: 20)->nullable();
            $table->string('vendor_email')->nullable();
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
        Schema::dropIfExists('ms_vendor');
    }
};
