<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registration_waves', function (Blueprint $table) {
            $table->date('exam_date')->nullable()->change();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->dateTime('exam_schedule')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Tetap nullable agar data wawancara fleksibel (kosong) tidak rusak saat rollback.
    }
};
