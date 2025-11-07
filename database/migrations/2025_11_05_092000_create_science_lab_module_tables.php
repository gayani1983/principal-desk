<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('science_lab_categories', function (Blueprint $table): void {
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

        Schema::create('science_lab_item_definitions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('science_lab_categories')->cascadeOnDelete();
            $table->string('name_en', 191);
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->enum('item_type', ['consumable', 'equipment']);
            $table->string('measurement_unit_en', 50);
            $table->string('measurement_unit_ta_uni', 50)->nullable();
            $table->string('measurement_unit_si_uni', 50)->nullable();
            $table->string('measurement_unit_ta_ttf', 50)->nullable();
            $table->string('measurement_unit_si_ttf', 50)->nullable();
            $table->boolean('is_perishable')->default(false);
            $table->decimal('low_stock_threshold', 10, 2)->nullable();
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
            $table->unique(['category_id', 'name_en']);
        });

        Schema::create('science_lab_stock', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('item_definition_id')->constrained('science_lab_item_definitions')->cascadeOnDelete();
            $table->string('serial_or_asset_tag', 150)->nullable()->unique();
            $table->decimal('current_quantity', 12, 2)->nullable();
            $table->enum('status', ['available', 'in_use', 'under_repair', 'damaged', 'discarded', 'for_sale'])->default('available');
            $table->string('location_en', 191)->nullable();
            $table->string('location_ta_uni', 191)->nullable();
            $table->string('location_si_uni', 191)->nullable();
            $table->string('location_ta_ttf', 191)->nullable();
            $table->string('location_si_ttf', 191)->nullable();
            $table->date('purchase_date')->nullable();
            $table->date('expiry_date')->nullable();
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
            $table->index('status');
        });

        Schema::create('science_lab_stock_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('stock_id')->constrained('science_lab_stock')->cascadeOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->enum('transaction_type', [
                'add_new_stock',
                'consume_quantity',
                'mark_damaged',
                'mark_expired',
                'dispose_item',
                'send_for_repair',
                'return_from_repair',
                'mark_for_sale',
                'item_sold',
            ]);
            $table->decimal('quantity_change', 12, 2)->nullable();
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
            $table->index(['stock_id', 'transaction_type']);
        });

        Schema::create('science_lab_staff_assignments', function (Blueprint $table): void {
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
        Schema::dropIfExists('science_lab_staff_assignments');
        Schema::dropIfExists('science_lab_stock_transactions');
        Schema::dropIfExists('science_lab_stock');
        Schema::dropIfExists('science_lab_item_definitions');
        Schema::dropIfExists('science_lab_categories');
    }
};
