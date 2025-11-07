<?php

namespace App\Models\Competition;

use App\Models\MasterClub;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompetitionEvent extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'competition_events';

    protected $fillable = [
        'competition_id',
        'name_en',
        'name_ta_uni',
        'name_si_uni',
        'name_ta_ttf',
        'name_si_ttf',
        'event_type',
        'club_id',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function competition(): BelongsTo
    {
        return $this->belongsTo(Competition::class, 'competition_id');
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(MasterClub::class, 'club_id');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(CompetitionParticipation::class, 'event_id');
    }

    public function staffAssignments(): HasMany
    {
        return $this->hasMany(CompetitionEventStaff::class, 'event_id');
    }

    public function staffMembers(): BelongsToMany
    {
        return $this->belongsToMany(MasterStaff::class, 'competition_event_staff', 'event_id', 'staff_id')
            ->withPivot(['role', 'created_by', 'updated_by', 'deleted_by', 'created_at', 'updated_at', 'deleted_at'])
            ->wherePivotNull('deleted_at');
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
