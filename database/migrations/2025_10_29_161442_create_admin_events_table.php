<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('admin_events', function (Blueprint $table) {
            $table->id();
            $table->string('event_code', 50);
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('academic_year_id');
            $table->string('title', 200);
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->time('event_time')->nullable();
            $table->time('end_time')->nullable();
            $table->boolean('all_day')->default(false);
            $table->unsignedBigInteger('venue_id')->nullable();
            $table->unsignedBigInteger('organizer_staff_id')->nullable();
            $table->string('responsibility', 200)->nullable();
            $table->enum('event_type', ['academic', 'exam', 'sports', 'meeting', 'ceremony', 'other'])->default('other');
            $table->enum('status', ['planned', 'ongoing', 'completed', 'cancelled'])->default('planned');

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['event_code', 'academic_year_id'], 'uk_admin_events_event_code_year');

            $table->index('event_code', 'idx_admin_events_event_code');
            $table->index('school_id', 'idx_admin_events_school_id');
            $table->index('academic_year_id', 'idx_admin_events_academic_year_id');
            $table->index('event_date', 'idx_admin_events_event_date');
            $table->index('status', 'idx_admin_events_status');
            $table->index('venue_id', 'idx_admin_events_venue_id');
            $table->index('organizer_staff_id', 'idx_admin_events_organizer_staff_id');

            $table->foreign('school_id')
                ->references('id')
                ->on('master_schools')
                ->cascadeOnDelete();

            $table->foreign('academic_year_id')
                ->references('id')
                ->on('master_academic_years')
                ->cascadeOnDelete();

            $table->foreign('venue_id')
                ->references('id')
                ->on('master_resources')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('organizer_staff_id')
                ->references('id')
                ->on('master_staff')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('created_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('updated_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();

            $table->foreign('deleted_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete()
                ->cascadeOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_events');
    }
};
