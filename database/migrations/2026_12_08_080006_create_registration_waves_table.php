<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registration_waves', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->unique();
            $table->string('academic_year', 20)->default('2027/2028');
            $table->date('start_date');
            $table->date('end_date');
            $table->date('exam_date')->nullable();
            $table->date('announcement_date')->nullable();
            $table->unsignedInteger('quota')->default(100);
            $table->json('tracks')->nullable();
            $table->unsignedBigInteger('registration_fee')->default(0);
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registration_waves');
    }
};
