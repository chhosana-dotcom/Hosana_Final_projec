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
        Schema::create('returns', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ItemID');
            $table->unsignedBigInteger('DispenseID');
            $table->integer('QuantityReturned');
            $table->string('Condition');
            $table->datetime('ReturnDate');
            $table->timestamps();
            
            $table->foreign('ItemID')->references('id')->on('items')->onDelete('cascade');
            $table->foreign('DispenseID')->references('id')->on('dispenses')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('returns');
    }
};
