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
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('PatientID');
            $table->unsignedBigInteger('PharmacistID');
            $table->string('DocterName');
            $table->datetime('PrescriptionDate');
            $table->string('Status')->default('Pending');
            $table->timestamps();
            
            $table->foreign('PatientID')->references('id')->on('patients')->onDelete('cascade');
            $table->foreign('PharmacistID')->references('id')->on('pharmacists')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
