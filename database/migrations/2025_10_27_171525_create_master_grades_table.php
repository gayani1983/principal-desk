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
        Schema::create('master_grades', function (Blueprint $table) {
            $table->id();
            $table->string('grade_code', 32)->unique();

            $table->foreignId('subsection_id')
                ->nullable()
                ->constrained('master_subsections')
                ->nullOnDelete();

            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->unsignedInteger('order_no')->nullable()->index('idx_grade_order');

            $table->enum('status', ['active', 'inactive'])->default('active')->index('idx_grade_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('subsection_id', 'idx_grade_subsection');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_grades');
    }
};
