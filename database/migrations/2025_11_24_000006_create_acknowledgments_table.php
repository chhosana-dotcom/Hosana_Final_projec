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
        Schema::create('acknowledgments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('RequisitionID');
            $table->unsignedBigInteger('StaffID');
            $table->datetime('AcknowledgmentDate');
            $table->string('Status');
            $table->timestamps();
            
            $table->foreign('RequisitionID')->references('id')->on('requisitions')->onDelete('cascade');
            $table->foreign('StaffID')->references('id')->on('staff')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('acknowledgments');
    }
};
