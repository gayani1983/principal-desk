<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects_reports')) {
            return;
        }

        Schema::create('projects_reports', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained('projects_main')->cascadeOnDelete();
            $table->date('report_date');

            $table->string('title_en', 191);
            $table->string('title_ta_uni', 191)->nullable();
            $table->string('title_si_uni', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();

            $table->text('body_en')->nullable();
            $table->text('body_ta_uni')->nullable();
            $table->text('body_si_uni')->nullable();
            $table->text('body_ta_ttf')->nullable();
            $table->text('body_si_ttf')->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index('report_date', 'idx_projects_reports_report_date');
            $table->index('deleted_at', 'idx_projects_reports_deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects_reports');
    }
};
