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
        Schema::create('dispenses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ItemID')->nullable();
            $table->unsignedBigInteger('PrescriptionID');
            $table->integer('QuantityDispensed');
            $table->string('BatchNumber')->nullable();
            $table->date('ExpiryDate')->nullable();
            $table->datetime('DispenseDate');
            $table->timestamps();
            
            $table->foreign('ItemID')->references('id')->on('items')->onDelete('set null');
            $table->foreign('PrescriptionID')->references('id')->on('prescriptions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dispenses');
    }
};
