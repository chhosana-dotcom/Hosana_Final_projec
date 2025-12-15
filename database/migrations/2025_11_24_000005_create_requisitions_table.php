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
        Schema::create('requisitions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('StaffID');
            $table->unsignedBigInteger('ItemID');
            $table->integer('QuantityRequested');
            $table->datetime('RequestedDate');
            $table->timestamps();
            
            $table->foreign('StaffID')->references('id')->on('staff')->onDelete('cascade');
            $table->foreign('ItemID')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('requisitions');
    }
};
