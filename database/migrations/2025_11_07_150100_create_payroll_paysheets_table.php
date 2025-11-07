<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_paysheets')) {
            return;
        }

        Schema::create('payroll_paysheets', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('paysheetno', 100)->comment('The paysheet number from the department');
            $table->unsignedSmallInteger('salary_year')->comment('The year of the salary (e.g., 2025)');
            $table->unsignedTinyInteger('salary_month')->comment('The month of the salary (1-12)');
            $table->decimal('gross_salary', 12, 2)->default(0.00)->comment('Total of all allowances');
            $table->decimal('total_deductions', 12, 2)->default(0.00)->comment('Total of all deductions');
            $table->decimal('net_salary', 12, 2)->default(0.00)->comment('Gross Salary - Total Deductions');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['staff_id', 'salary_year', 'salary_month'], 'uk_payroll_paysheets_staff_year_month');
            $table->index('paysheetno', 'idx_payroll_paysheets_paysheetno');
            $table->index(['salary_year', 'salary_month'], 'idx_payroll_paysheets_year_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_paysheets');
    }
};
