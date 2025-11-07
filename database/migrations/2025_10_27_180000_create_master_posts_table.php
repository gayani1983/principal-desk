<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('master_posts')) {
            return;
        }

        Schema::create('master_posts', function (Blueprint $table) {
            $table->id();
            $table->string('post_code', 64)->unique();

            $table->string('name_en', 191)->nullable();
            $table->string('name_ta', 191)->nullable();
            $table->string('name_si', 191)->nullable();
            $table->string('name_ta_ttf', 191)->nullable();
            $table->string('name_si_ttf', 191)->nullable();

            $table->text('description_en')->nullable();
            $table->text('description_ta')->nullable();
            $table->text('description_si')->nullable();
            $table->text('description_ta_ttf')->nullable();
            $table->text('description_si_ttf')->nullable();

            $table->enum('category', ['leadership', 'administrative', 'support', 'other'])
                ->default('leadership')
                ->index('idx_master_posts_category');

            $table->unsignedInteger('order_no')->nullable()->index('idx_master_posts_order_no');

            $table->enum('status', ['active', 'inactive'])
                ->default('active')
                ->index('idx_master_posts_status');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_posts');
    }
};
