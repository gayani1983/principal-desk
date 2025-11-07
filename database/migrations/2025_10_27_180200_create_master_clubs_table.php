<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_clubs')) {
            return;
        }

        Schema::create('master_clubs', function (Blueprint $table) {
            $table->id();
            $table->string('club_code', 64)->unique();

            $table->string('title_en', 191)->nullable();
            $table->string('title_ta', 191)->nullable();
            $table->string('title_si', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_ta')->nullable();
            $table->text('description_si')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();

            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->index('idx_master_clubs_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_clubs');
    }
};
