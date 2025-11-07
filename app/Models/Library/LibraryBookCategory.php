<?php

namespace App\Models\Library;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryBookCategory extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_book_categories';

    protected $fillable = [
        'name_en',
        'name_ta_uni',
        'name_si_uni',
        'name_ta_ttf',
        'name_si_ttf',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function books(): HasMany
    {
        return $this->hasMany(LibraryBook::class, 'category_id');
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
