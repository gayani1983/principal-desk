<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects_main')) {
            return;
        }

        Schema::create('projects_main', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->foreignId('plan_activity_id')->nullable()->constrained('plan_activities')->nullOnDelete();
            $table->foreignId('project_lead_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();

            $table->string('title_en', 191);
            $table->string('title_ta_uni', 191)->nullable();
            $table->string('title_si_uni', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();

            $table->date('start_date');
            $table->date('completion_date')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->json('gantt_chart_json')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('status', 'idx_projects_main_status');
            $table->index('start_date', 'idx_projects_main_start_date');
            $table->index('completion_date', 'idx_projects_main_completion_date');
            $table->index('deleted_at', 'idx_projects_main_deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects_main');
    }
};
