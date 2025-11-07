<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('circular_tag')) {
            return;
        }

        Schema::create('circular_tag', function (Blueprint $table): void {
            $table->foreignId('circular_id')->constrained('circulars')->cascadeOnDelete();
            $table->foreignId('doc_tag_id')->constrained('doc_tags')->cascadeOnDelete();
            $table->timestamp('created_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();

            $table->primary(['circular_id', 'doc_tag_id'], 'pk_circular_tag');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('circular_tag');
    }
};
