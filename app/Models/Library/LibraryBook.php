<?php

namespace App\Models\Library;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryBook extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_books';

    protected $fillable = [
        'category_id',
        'title_en',
        'title_ta_uni',
        'title_si_uni',
        'title_ta_ttf',
        'title_si_ttf',
        'author_en',
        'author_ta_uni',
        'author_si_uni',
        'author_ta_ttf',
        'author_si_ttf',
        'isbn',
        'publisher_en',
        'publisher_ta_uni',
        'publisher_si_uni',
        'publisher_ta_ttf',
        'publisher_si_ttf',
        'number_of_pages',
        'cover_page_url',
        'summary_en',
        'summary_ta_uni',
        'summary_si_uni',
        'summary_ta_ttf',
        'summary_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'number_of_pages' => 'int',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(LibraryBookCategory::class, 'category_id');
    }

    public function copies(): HasMany
    {
        return $this->hasMany(LibraryBookCopy::class, 'book_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
