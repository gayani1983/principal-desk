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
        Schema::create('master_subjects', function (Blueprint $table) {
            $table->id();
            $table->string('subject_code', 64)->unique();

            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->string('short_name_en', 64)->nullable();
            $table->string('short_name_ta', 64)->nullable();
            $table->string('short_name_si', 64)->nullable();
            $table->string('short_name_ta_ttf', 64)->nullable();
            $table->string('short_name_si_ttf', 64)->nullable();

            $table->enum('subject_type', ['core', 'elective', 'optional', 'other'])->default('core');
            $table->enum('status', ['active', 'inactive'])->default('active')->index();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_subjects');
    }
};
