<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 40)->unique()->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('registration_wave_id')->constrained('registration_waves')->restrictOnDelete();
            $table->string('track', 30)->default('reguler');
            $table->string('status', 30)->default('draft');
            $table->text('verification_notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('submitted_at')->nullable();

            // Biodata calon murid
            $table->string('full_name')->nullable();
            $table->string('nisn', 20)->nullable();
            $table->string('nik', 20)->nullable();
            $table->enum('gender', ['L', 'P'])->nullable();
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->default('Islam');
            $table->unsignedTinyInteger('child_order')->nullable();
            $table->unsignedTinyInteger('siblings_count')->nullable();
            $table->string('previous_school')->nullable();
            $table->string('previous_school_npsn', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable();

            // Alamat & Zonasi (Leaflet + Haversine)
            $table->text('address')->nullable();
            $table->string('rt_rw', 20)->nullable();
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('city', 100)->default('Semarang');
            $table->string('postal_code', 10)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('distance_km', 8, 2)->nullable();

            // Data Orang Tua / Wali
            $table->string('father_name')->nullable();
            $table->string('father_nik', 20)->nullable();
            $table->string('father_job', 100)->nullable();
            $table->string('father_phone', 30)->nullable();
            $table->string('mother_name')->nullable();
            $table->string('mother_nik', 20)->nullable();
            $table->string('mother_job', 100)->nullable();
            $table->string('mother_phone', 30)->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_phone', 30)->nullable();
            $table->string('parent_income_range', 60)->nullable();

            // Nilai Rapor, Tahfidz & Prestasi
            $table->decimal('average_report_score', 5, 2)->nullable();
            $table->unsignedTinyInteger('quran_juz_memorized')->default(0);
            $table->string('achievement_level', 40)->nullable();
            $table->text('achievement_description')->nullable();

            // Berkas Private (local disk)
            $table->string('doc_kk')->nullable();
            $table->string('doc_akta')->nullable();
            $table->string('doc_skl')->nullable();
            $table->string('doc_photo')->nullable();
            $table->string('doc_achievement')->nullable();

            // Seleksi & Penilaian
            $table->string('exam_room', 60)->nullable();
            $table->dateTime('exam_schedule')->nullable();
            $table->decimal('selection_score_academic', 5, 2)->nullable();
            $table->decimal('selection_score_quran', 5, 2)->nullable();
            $table->decimal('selection_score_interview', 5, 2)->nullable();
            $table->decimal('selection_final_score', 5, 2)->nullable();
            $table->text('selection_notes')->nullable();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrations');
    }
};
