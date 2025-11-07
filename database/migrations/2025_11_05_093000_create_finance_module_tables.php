<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('finance_accounts', function (Blueprint $table): void {
            $table->id();
            $table->string('account_code', 50)->unique();
            $table->string('title_en', 191);
            $table->string('title_ta_uni', 191)->nullable();
            $table->string('title_si_uni', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();
            $table->enum('type', ['income', 'expense']);
            $table->string('group_en', 191)->nullable();
            $table->string('group_ta_uni', 191)->nullable();
            $table->string('group_si_uni', 191)->nullable();
            $table->string('group_ta_ttf', 191)->nullable();
            $table->string('group_si_ttf', 191)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('finance_fund_sources', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 191)->unique();
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->decimal('current_balance', 14, 2)->default(0);
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('finance_payment_methods', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 150)->unique();
            $table->string('name_ta_uni', 150)->nullable();
            $table->string('name_si_uni', 150)->nullable();
            $table->string('name_ta_ttf', 150)->nullable();
            $table->string('name_si_ttf', 150)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('finance_transactions', function (Blueprint $table): void {
            $table->id();
            $table->date('transaction_date');
            $table->foreignId('finance_account_id')->constrained('finance_accounts')->cascadeOnDelete();
            $table->foreignId('fund_source_id')->constrained('finance_fund_sources')->cascadeOnDelete();
            $table->enum('type', ['income', 'expense']);
            $table->decimal('amount', 14, 2);
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->foreignId('payment_method_id')->nullable()->constrained('finance_payment_methods')->nullOnDelete();
            $table->string('reference_number', 150)->nullable();
            $table->foreignId('staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['transaction_date', 'type']);
        });

        Schema::create('finance_staff', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('role_en', 191);
            $table->string('role_ta_uni', 191)->nullable();
            $table->string('role_si_uni', 191)->nullable();
            $table->string('role_ta_ttf', 191)->nullable();
            $table->string('role_si_ttf', 191)->nullable();
            $table->date('assigned_date')->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('staff_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('finance_staff');
        Schema::dropIfExists('finance_transactions');
        Schema::dropIfExists('finance_payment_methods');
        Schema::dropIfExists('finance_fund_sources');
        Schema::dropIfExists('finance_accounts');
    }
};
