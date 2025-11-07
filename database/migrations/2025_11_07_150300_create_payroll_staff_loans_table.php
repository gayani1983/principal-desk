<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_staff_loans')) {
            return;
        }

        Schema::create('payroll_staff_loans', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->foreignId('payroll_component_type_id')->constrained('payroll_component_types')->cascadeOnDelete();
            $table->decimal('total_loan_amount', 12, 2)->comment('The full principal amount of the loan');
            $table->decimal('monthly_deduction_amount', 10, 2)->comment('The fixed amount to be deducted each month');
            $table->date('start_date')->comment('The date the loan deductions begin');
            $table->date('end_date')->nullable()->comment('The expected end date');
            $table->string('loan_account_number', 100)->nullable()->comment('Reference or account number for the loan');
            $table->enum('status', ['active', 'completed', 'on_hold'])->default('active');
            $table->text('remarks_en')->nullable();
            $table->text('remarks_ta_uni')->nullable();
            $table->text('remarks_si_uni')->nullable();
            $table->text('remarks_ta_ttf')->nullable();
            $table->text('remarks_si_ttf')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->index(['staff_id', 'status'], 'idx_payroll_staff_loans_staff_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_staff_loans');
    }
};
