<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_definition_filters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('definition_id')->constrained('report_definitions')->cascadeOnDelete();
            $table->string('field_key', 150);
            $table->enum('operator', ['=', '!=', '>', '>=', '<', '<=', 'between', 'in', 'not_in', 'like', 'ilike', 'starts_with', 'ends_with', 'is_null', 'is_not_null']);
            $table->json('value_json')->nullable();
            $table->string('logic_group', 50)->nullable();
            $table->integer('order_no')->default(0);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['definition_id', 'order_no'], 'idx_report_definition_filters_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_definition_filters');
    }
};
