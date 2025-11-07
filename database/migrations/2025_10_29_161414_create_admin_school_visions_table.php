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
        Schema::create('admin_school_visions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->text('vision_en')->nullable();
            $table->text('vision_ta')->nullable();
            $table->text('vision_si')->nullable();
            $table->text('vision_ta_ttf')->nullable();
            $table->text('vision_si_ttf')->nullable();
            $table->text('mission_en')->nullable();
            $table->text('mission_ta')->nullable();
            $table->text('mission_si')->nullable();
            $table->text('mission_ta_ttf')->nullable();
            $table->text('mission_si_ttf')->nullable();
            $table->text('motto_en')->nullable();
            $table->text('motto_ta')->nullable();
            $table->text('motto_si')->nullable();
            $table->text('motto_ta_ttf')->nullable();
            $table->text('motto_si_ttf')->nullable();
            $table->text('logo_url')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['school_id', 'academic_year_id'], 'uk_admin_school_visions_school_year');

            $table->index('school_id', 'idx_admin_school_visions_school_id');
            $table->index('academic_year_id', 'idx_admin_school_visions_academic_year_id');

            $table->foreign('school_id')
                ->references('id')
                ->on('master_schools')
                ->cascadeOnDelete();

            $table->foreign('academic_year_id')
                ->references('id')
                ->on('master_academic_years')
                ->cascadeOnDelete();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('deleted_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_school_visions');
    }
};
