<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_moe_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('master_academic_year_id')
                ->constrained('master_academic_years')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->enum('school_type', ['All', 'Muslim', 'Sinhala_Tamil']);
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->string('title_en', 191);
            $table->string('title_ta', 191)->nullable();
            $table->string('title_si', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();
            $table->text('details_en')->nullable();
            $table->text('details_ta')->nullable();
            $table->text('details_si')->nullable();
            $table->text('details_ta_ttf')->nullable();
            $table->text('details_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['start_date', 'end_date'], 'idx_date_range');
            $table->index('school_type', 'idx_school_type');
            $table->index('created_by', 'idx_moe_event_created_by');
            $table->index('updated_by', 'idx_moe_event_updated_by');
            $table->index('deleted_by', 'idx_moe_event_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_moe_events');
    }
};
