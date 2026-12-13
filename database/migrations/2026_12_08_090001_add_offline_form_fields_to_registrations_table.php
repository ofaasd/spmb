<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->string('previous_school_address')->nullable()->after('previous_school_npsn');
            $table->text('parent_address')->nullable()->after('parent_income_range');
            $table->string('parent_religion', 30)->nullable()->default('Islam')->after('parent_address');

            $table->unsignedTinyInteger('father_age')->nullable()->after('father_name');
            $table->string('father_education', 60)->nullable()->after('father_age');
            $table->string('father_income', 60)->nullable()->after('father_phone');

            $table->unsignedTinyInteger('mother_age')->nullable()->after('mother_name');
            $table->string('mother_education', 60)->nullable()->after('mother_age');
            $table->string('mother_income', 60)->nullable()->after('mother_phone');

            $table->string('doc_nisn')->nullable()->after('doc_achievement');
            $table->string('other_school_applied')->nullable()->after('doc_nisn');

            $table->unsignedTinyInteger('dependents_schooling_count')->nullable()->after('other_school_applied');
            $table->unsignedTinyInteger('dependents_not_schooling_count')->nullable()->after('dependents_schooling_count');
            $table->string('info_source')->nullable()->after('dependents_not_schooling_count');
            $table->text('reason_choosing_school')->nullable()->after('info_source');
            $table->text('expectations')->nullable()->after('reason_choosing_school');
            $table->json('worship_habits')->nullable()->after('expectations');
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn([
                'previous_school_address',
                'parent_address',
                'parent_religion',
                'father_age',
                'father_education',
                'father_income',
                'mother_age',
                'mother_education',
                'mother_income',
                'doc_nisn',
                'other_school_applied',
                'dependents_schooling_count',
                'dependents_not_schooling_count',
                'info_source',
                'reason_choosing_school',
                'expectations',
                'worship_habits',
            ]);
        });
    }
};
