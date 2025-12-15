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
        Schema::create('issuances', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ItemID');
            $table->string('RecipientType');
            $table->unsignedBigInteger('RecipientID')->nullable();
            $table->datetime('DateIssued');
            $table->text('ReasonOfIssuance')->nullable();
            $table->timestamps();
            
            $table->foreign('ItemID')->references('id')->on('items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('issuances');
    }
};
