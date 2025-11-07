<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admin_school_calender', function (Blueprint $table): void {
            $table->id();
            $table->date('date');
            $table->enum('type', ['curriculum', 'co_curriculum', 'administration', 'other']);
            $table->string('title_en', 191);
            $table->string('title_ta', 191)->nullable();
            $table->string('title_si', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();
            $table->text('note')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->foreignId('organizer_staff_id')->nullable()->constrained('master_staff')->nullOnDelete();
            $table->foreignId('venue_id')->nullable()->constrained('master_resources')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete()->cascadeOnUpdate();
            $table->timestamps();
            $table->softDeletes();

            $table->index('date', 'idx_date');
            $table->index('type', 'idx_type');
            $table->index('created_by', 'idx_event_created_by');
            $table->index('updated_by', 'idx_event_updated_by');
            $table->index('deleted_by', 'idx_event_deleted_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_school_calender');
    }
};
