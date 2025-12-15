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
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('ItemName');
            $table->string('Category');
            $table->text('Description')->nullable();
            $table->string('Supplier');
            $table->decimal('UnitPrice', 10, 2);
            $table->integer('InitialQuantity')->default(0);
            $table->date('ExpiryDate')->nullable();
            $table->integer('CurrentStock')->default(0);
            $table->integer('ReorderLevel')->default(10);
            $table->enum('Status', ['Active', 'Inactive', 'Discontinued'])->default('Active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
