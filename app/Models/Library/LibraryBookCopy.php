<?php

namespace App\Models\Library;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryBookCopy extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_book_copies';

    protected $fillable = [
        'book_id',
        'accession_number',
        'status',
        'purchase_date',
        'obtained_from_en',
        'obtained_from_ta_uni',
        'obtained_from_si_uni',
        'obtained_from_ta_ttf',
        'obtained_from_si_ttf',
        'remarks_en',
        'remarks_ta_uni',
        'remarks_si_uni',
        'remarks_ta_ttf',
        'remarks_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'book_id');
    }

    public function lendings(): HasMany
    {
        return $this->hasMany(LibraryBookLending::class, 'book_copy_id');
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
