<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('library_book_categories', function (Blueprint $table): void {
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

        Schema::create('library_books', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('category_id')->constrained('library_book_categories')->cascadeOnDelete();
            $table->string('title_en', 191);
            $table->string('title_ta_uni', 191)->nullable();
            $table->string('title_si_uni', 191)->nullable();
            $table->string('title_ta_ttf', 191)->nullable();
            $table->string('title_si_ttf', 191)->nullable();

            $table->string('author_en', 191)->nullable();
            $table->string('author_ta_uni', 191)->nullable();
            $table->string('author_si_uni', 191)->nullable();
            $table->string('author_ta_ttf', 191)->nullable();
            $table->string('author_si_ttf', 191)->nullable();
            $table->string('isbn', 50)->nullable()->unique();
            $table->string('publisher_en', 191)->nullable();
            $table->string('publisher_ta_uni', 191)->nullable();
            $table->string('publisher_si_uni', 191)->nullable();
            $table->string('publisher_ta_ttf', 191)->nullable();
            $table->string('publisher_si_ttf', 191)->nullable();
            $table->unsignedSmallInteger('number_of_pages')->nullable();
            $table->string('cover_page_url', 191)->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_ta_uni')->nullable();
            $table->text('summary_si_uni')->nullable();
            $table->text('summary_ta_ttf')->nullable();
            $table->text('summary_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->index('title_en');
            $table->index('author_en');
        });

        Schema::create('library_book_copies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('book_id')->constrained('library_books')->cascadeOnDelete();
            $table->string('accession_number', 100)->unique();
            $table->enum('status', ['available', 'borrowed', 'damaged', 'lost', 'reference_only'])->default('available');
            $table->date('purchase_date')->nullable();
            $table->string('obtained_from_en', 191)->nullable();
            $table->string('obtained_from_ta_uni', 191)->nullable();
            $table->string('obtained_from_si_uni', 191)->nullable();
            $table->string('obtained_from_ta_ttf', 191)->nullable();
            $table->string('obtained_from_si_ttf', 191)->nullable();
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
        });

        Schema::create('library_members', function (Blueprint $table): void {
            $table->id();
            $table->string('member_type', 100);
            $table->unsignedBigInteger('member_id');
            $table->enum('status', ['active', 'suspended'])->default('active');
            $table->date('joined_at')->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['member_type', 'member_id']);
            $table->index('status');
        });

        Schema::create('library_staff_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('staff_id')->constrained('master_staff')->cascadeOnDelete();
            $table->string('role_en', 191);
            $table->string('role_ta_uni', 191)->nullable();
            $table->string('role_si_uni', 191)->nullable();
            $table->string('role_ta_ttf', 191)->nullable();
            $table->string('role_si_ttf', 191)->nullable();
            $table->date('assigned_date')->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('staff_id');
        });

        Schema::create('library_committees', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('student_id')->constrained('master_students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('master_academic_years')->cascadeOnDelete();
            $table->string('role_en', 191);
            $table->string('role_ta_uni', 191)->nullable();
            $table->string('role_si_uni', 191)->nullable();
            $table->string('role_ta_ttf', 191)->nullable();
            $table->string('role_si_ttf', 191)->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'academic_year_id']);
        });

        Schema::create('library_book_lendings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('book_copy_id')->constrained('library_book_copies')->cascadeOnDelete();
            $table->foreignId('library_member_id')->constrained('library_members')->cascadeOnDelete();
            $table->dateTime('borrowed_date');
            $table->dateTime('due_date');
            $table->dateTime('returned_date')->nullable();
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
            $table->index(['book_copy_id', 'returned_date']);
        });

        Schema::create('library_fines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('book_lending_id')->constrained('library_book_lendings')->cascadeOnDelete();
            $table->decimal('fine_amount', 10, 2);
            $table->enum('status', ['pending', 'paid', 'waived'])->default('pending');
            $table->dateTime('paid_date')->nullable();
            $table->text('notes_en')->nullable();
            $table->text('notes_ta_uni')->nullable();
            $table->text('notes_si_uni')->nullable();
            $table->text('notes_ta_ttf')->nullable();
            $table->text('notes_si_ttf')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
            $table->unique('book_lending_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('library_fines');
        Schema::dropIfExists('library_book_lendings');
        Schema::dropIfExists('library_committees');
        Schema::dropIfExists('library_staff_assignments');
        Schema::dropIfExists('library_members');
        Schema::dropIfExists('library_book_copies');
        Schema::dropIfExists('library_books');
        Schema::dropIfExists('library_book_categories');
    }
};
