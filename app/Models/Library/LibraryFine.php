<?php

namespace App\Models\Library;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryFine extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_fines';

    protected $fillable = [
        'book_lending_id',
        'fine_amount',
        'status',
        'paid_date',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'fine_amount' => 'decimal:2',
        'paid_date' => 'datetime',
    ];

    public function lending(): BelongsTo
    {
        return $this->belongsTo(LibraryBookLending::class, 'book_lending_id');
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
