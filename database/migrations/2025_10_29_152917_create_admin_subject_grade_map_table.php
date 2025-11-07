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
        Schema::create('admin_subject_grade_map', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('subject_id');
            $table->unsignedBigInteger('grade_id');

            $table->unique(['subject_id', 'grade_id'], 'uk_admin_subject_grade_map_subject_grade');
            $table->index('subject_id', 'idx_admin_subject_grade_map_subject_id');
            $table->index('grade_id', 'idx_admin_subject_grade_map_grade_id');

            $table->foreign('subject_id')
                ->references('id')
                ->on('master_subjects')
                ->cascadeOnDelete();

            $table->foreign('grade_id')
                ->references('id')
                ->on('master_grades')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_subject_grade_map');
    }
};
