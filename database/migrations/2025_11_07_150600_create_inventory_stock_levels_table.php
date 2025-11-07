<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_stock_levels')) {
            return;
        }

        Schema::create('inventory_stock_levels', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('item_master_id')->constrained('inventory_item_masters')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('master_sections')->cascadeOnDelete();
            $table->decimal('current_quantity', 10, 2)->default(0.00);
            $table->decimal('reorder_level', 10, 2)->nullable();
            $table->timestamps();

            $table->unique(['item_master_id', 'section_id'], 'uk_inventory_stock_levels_item_section');
            $table->index('section_id', 'idx_inventory_stock_levels_section');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_stock_levels');
    }
};
