<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('plan_five_year_plans', 'academic_year_id')) {
            Schema::table('plan_five_year_plans', function (Blueprint $table): void {
                $table->foreignId('academic_year_id')->after('id')
                    ->constrained('master_academic_years')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('plan_annual_implementation_plans', 'academic_year_id')) {
            Schema::table('plan_annual_implementation_plans', function (Blueprint $table): void {
                $table->foreignId('academic_year_id')->after('id')
                    ->constrained('master_academic_years')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('plan_annual_implementation_plans', 'academic_year_id')) {
            Schema::table('plan_annual_implementation_plans', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('academic_year_id');
            });
        }

        if (Schema::hasColumn('plan_five_year_plans', 'academic_year_id')) {
            Schema::table('plan_five_year_plans', function (Blueprint $table): void {
                $table->dropConstrainedForeignId('academic_year_id');
            });
        }
    }
};
