<?php

namespace App\Models\Library;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryBookLending extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_book_lendings';

    protected $fillable = [
        'book_copy_id',
        'library_member_id',
        'borrowed_date',
        'due_date',
        'returned_date',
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
        'borrowed_date' => 'datetime',
        'due_date' => 'datetime',
        'returned_date' => 'datetime',
    ];

    public function bookCopy(): BelongsTo
    {
        return $this->belongsTo(LibraryBookCopy::class, 'book_copy_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(LibraryMember::class, 'library_member_id');
    }

    public function fine(): HasOne
    {
        return $this->hasOne(LibraryFine::class, 'book_lending_id');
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
