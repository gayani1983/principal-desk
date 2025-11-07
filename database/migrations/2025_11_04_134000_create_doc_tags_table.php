<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('doc_tags')) {
            return;
        }

        Schema::create('doc_tags', function (Blueprint $table): void {
            $table->id();
            $table->string('tag_name', 100)->unique('uk_doc_tags_tag_name');
            $table->string('slug', 120)->unique('uk_doc_tags_slug');
            $table->timestamps();
            $table->softDeletes();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doc_tags');
    }
};
