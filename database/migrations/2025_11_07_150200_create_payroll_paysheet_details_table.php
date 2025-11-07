<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('payroll_paysheet_details')) {
            return;
        }

        Schema::create('payroll_paysheet_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('payroll_paysheet_id')->constrained('payroll_paysheets')->cascadeOnDelete();
            $table->foreignId('payroll_component_type_id')->constrained('payroll_component_types')->cascadeOnDelete();
            $table->decimal('amount', 10, 2)->comment('The monetary value for this line item');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['payroll_paysheet_id', 'payroll_component_type_id'], 'uk_payroll_paysheet_details_sheet_component');
            $table->index('payroll_component_type_id', 'idx_payroll_paysheet_details_component');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payroll_paysheet_details');
    }
};
