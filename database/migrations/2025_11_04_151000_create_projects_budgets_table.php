<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects_budgets')) {
            return;
        }

        Schema::create('projects_budgets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('project_id')->constrained('projects_main')->cascadeOnDelete();
            $table->foreignId('plan_expense_source_id')->constrained('plan_expense_sources')->cascadeOnDelete();
            $table->json('budget_details_json')->nullable();
            $table->decimal('proposed_amount', 15, 2)->default(0.00);
            $table->decimal('approved_amount', 15, 2)->nullable();

            $table->string('remarks_en', 191)->nullable();
            $table->string('remarks_ta_uni', 191)->nullable();
            $table->string('remarks_si_uni', 191)->nullable();
            $table->string('remarks_ta_ttf', 191)->nullable();
            $table->string('remarks_si_ttf', 191)->nullable();

            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['project_id', 'plan_expense_source_id'], 'uk_projects_budgets_project_expense');
            $table->index('deleted_at', 'idx_projects_budgets_deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects_budgets');
    }
};
