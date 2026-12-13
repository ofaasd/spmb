<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('npsn', 30)->nullable();
            $table->string('accreditation', 20)->nullable();
            $table->string('tagline')->nullable();
            $table->string('academic_year', 20)->default('2027/2028');
            $table->string('principal_name')->nullable();
            $table->string('principal_photo')->nullable();
            $table->longText('principal_greeting')->nullable();
            $table->longText('vision')->nullable();
            $table->longText('mission')->nullable();
            $table->longText('history')->nullable();
            $table->longText('facilities')->nullable();
            $table->longText('achievements')->nullable();
            $table->string('logo')->nullable();
            $table->string('banner_image')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('max_zoning_distance_km', 6, 2)->default(10.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_profiles');
    }
};
