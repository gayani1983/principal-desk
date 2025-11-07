<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_board_of_survey_details')) {
            return;
        }

        Schema::create('inventory_board_of_survey_details', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('board_of_survey_id')->constrained('inventory_board_of_surveys')->cascadeOnDelete();
            $table->foreignId('item_master_id')->constrained('inventory_item_masters')->cascadeOnDelete();
            $table->decimal('balance_by_ledger', 10, 2);
            $table->decimal('stock_in_hand', 10, 2);
            $table->decimal('surplus', 10, 2)->default(0.00);
            $table->decimal('shortage', 10, 2)->default(0.00);
            $table->text('note_en')->nullable();
            $table->text('note_ta_uni')->nullable();
            $table->text('note_si_uni')->nullable();
            $table->text('note_ta_ttf')->nullable();
            $table->text('note_si_ttf')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unique(['board_of_survey_id', 'item_master_id'], 'uk_inventory_survey_details_survey_item');
            $table->index('item_master_id', 'idx_inventory_survey_details_item');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_board_of_survey_details');
    }
};
