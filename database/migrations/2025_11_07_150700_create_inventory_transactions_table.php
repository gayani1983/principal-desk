<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('inventory_transactions')) {
            return;
        }

        Schema::create('inventory_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('item_master_id')->constrained('inventory_item_masters')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('master_sections')->cascadeOnDelete();
            $table->date('transaction_date');
            $table->enum('transaction_type', [
                'received',
                'issued',
                'discarded',
                'sold_by_survey',
                'sent_for_repair',
                'returned_from_repair',
                'adjustment_surplus',
                'adjustment_shortage',
            ]);
            $table->decimal('quantity', 10, 2);
            $table->string('voucher_no', 100)->nullable();
            $table->string('ledger_book_no', 50)->nullable();
            $table->string('ledger_page_no', 50)->nullable();
            $table->string('from_whom_received', 191)->nullable();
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

            $table->index('transaction_date', 'idx_inventory_transactions_date');
            $table->index('voucher_no', 'idx_inventory_transactions_voucher');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_transactions');
    }
};
