<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['PharmacistID']);
        });

        DB::statement('ALTER TABLE prescriptions DROP COLUMN PharmacistID');
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->unsignedBigInteger('PharmacistID')->nullable()->after('PatientID');
            $table->foreign('PharmacistID')->references('id')->on('pharmacists')->onDelete('cascade');
        });
    }
};
