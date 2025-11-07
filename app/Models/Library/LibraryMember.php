<?php

namespace App\Models\Library;

use App\Models\MasterStaff;
use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LibraryMember extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'library_members';

    protected $fillable = [
        'member_type',
        'member_id',
        'status',
        'joined_at',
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
        'joined_at' => 'date',
    ];

    public function lendings(): HasMany
    {
        return $this->hasMany(LibraryBookLending::class, 'library_member_id');
    }

    public function resolveMember(): MasterStaff|MasterStudent|null
    {
        return match ($this->member_type) {
            'staff' => MasterStaff::find($this->member_id),
            'student' => MasterStudent::find($this->member_id),
            default => null,
        };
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
