<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_component_types')) {
            return;
        }

        Schema::create('payroll_component_types', function (Blueprint $table): void {
            $table->id();
            $table->string('component_code', 50)->comment('A unique code like BASIC, COLA, WNO, etc.');
            $table->string('name_en', 191)->comment('e.g., Basic Salary');
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->enum('type', ['allowance', 'deduction'])->comment('Specifies if this is an addition or subtraction');
            $table->boolean('is_loan_type')->default(false)->comment('Set to 1 if this is a loan that should be tracked');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique('component_code', 'uk_payroll_component_types_code');
            $table->index('type', 'idx_payroll_component_types_type');
            $table->index('is_loan_type', 'idx_payroll_component_types_is_loan_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_component_types');
    }
};
