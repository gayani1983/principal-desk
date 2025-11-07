<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_board_of_surveys')) {
            return;
        }

        Schema::create('inventory_board_of_surveys', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('master_sections')->cascadeOnDelete();
            $table->date('survey_date');
            $table->enum('status', ['pending', 'in_progress', 'completed', 'approved'])->default('pending');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['academic_year_id', 'section_id'], 'uk_inventory_board_of_surveys_year_section');
            $table->index('section_id', 'idx_inventory_board_of_surveys_section');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_board_of_surveys');
    }
};
