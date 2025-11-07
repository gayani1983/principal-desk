<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_item_masters')) {
            return;
        }

        Schema::create('inventory_item_masters', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('inventory_item_category_id')->nullable()->constrained('inventory_item_categories')->nullOnDelete();
            $table->string('item_code', 100)->comment('Item code such as F-CHR-001');
            $table->string('name_en', 191);
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->string('unit_of_measure', 50)->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique('item_code', 'uk_inventory_item_masters_code');
            $table->index('inventory_item_category_id', 'idx_inventory_item_masters_category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_item_masters');
    }
};
