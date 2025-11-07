<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure reruns after partial failures start from a clean slate.
        Schema::dropIfExists('competition_participation_students');
        Schema::dropIfExists('competition_event_staff');
        Schema::dropIfExists('competition_participations');
        Schema::dropIfExists('competition_events');
        Schema::dropIfExists('competitions');
        Schema::dropIfExists('competition_achievement_types');
        Schema::dropIfExists('competition_categories');

        Schema::create('competition_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 191)->unique();
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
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

        Schema::create('competition_achievement_types', function (Blueprint $table): void {
            $table->id();
            $table->string('name_en', 191)->unique();
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->integer('points')->nullable();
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

        Schema::create('competitions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('competition_categories')->nullOnDelete();
            $table->string('name_en', 191);
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->enum('competition_level', ['school', 'divisional', 'zonal', 'provincial', 'national', 'other']);
            $table->enum('competition_type', ['curriculum', 'co-curriculum']);
            $table->unsignedSmallInteger('year');
            $table->text('description_en')->nullable();
            $table->text('description_ta_uni')->nullable();
            $table->text('description_si_uni')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();
            $table->string('location_en', 191)->nullable();
            $table->string('location_ta_uni', 191)->nullable();
            $table->string('location_si_uni', 191)->nullable();
            $table->string('location_ta_ttf', 191)->nullable();
            $table->string('location_si_ttf', 191)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['competition_level', 'competition_type']);
            $table->index('year');
        });

        Schema::create('competition_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('competition_id')->constrained('competitions')->cascadeOnDelete();
            $table->string('name_en', 191);
            $table->string('name_ta_uni', 191)->nullable();
            $table->string('name_si_uni', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();
            $table->enum('event_type', ['individual', 'group']);
            $table->foreignId('club_id')->nullable()->constrained('master_clubs')->nullOnDelete();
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
            $table->index('event_type');
        });

        Schema::create('competition_participations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained('competition_events')->cascadeOnDelete();
            $table->foreignId('achievement_type_id')->nullable()->constrained('competition_achievement_types')->nullOnDelete();
            $table->string('group_name_en', 191)->nullable();
            $table->string('group_name_ta_uni', 191)->nullable();
            $table->string('group_name_si_uni', 191)->nullable();
            $table->string('group_name_ta_ttf', 191)->nullable();
            $table->string('group_name_si_ttf', 191)->nullable();
            $table->string('certificate_url', 191)->nullable();
            $table->text('photo_urls')->nullable();
            $table->text('remarks_en')->nullable();
            $table->text('remarks_ta_uni')->nullable();
            $table->text('remarks_si_uni')->nullable();
            $table->text('remarks_ta_ttf')->nullable();
            $table->text('remarks_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('event_id');
        });

        Schema::create('competition_event_staff', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('event_id')->constrained('competition_events')->cascadeOnDelete();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->enum('role', ['leader', 'member'])->default('member');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['event_id', 'staff_id']);
        });

        Schema::create('competition_participation_students', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('participation_id')->constrained('competition_participations')->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['participation_id', 'student_id'], 'comp_participants_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_participation_students');
        Schema::dropIfExists('competition_event_staff');
        Schema::dropIfExists('competition_participations');
        Schema::dropIfExists('competition_events');
        Schema::dropIfExists('competitions');
        Schema::dropIfExists('competition_achievement_types');
        Schema::dropIfExists('competition_categories');
    }
};
