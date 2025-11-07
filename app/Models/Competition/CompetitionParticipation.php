<?php

namespace App\Models\Competition;

use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompetitionParticipation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'competition_participations';

    protected $fillable = [
        'event_id',
        'achievement_type_id',
        'group_name_en',
        'group_name_ta_uni',
        'group_name_si_uni',
        'group_name_ta_ttf',
        'group_name_si_ttf',
        'certificate_url',
        'photo_urls',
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
        'photo_urls' => 'array',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(CompetitionEvent::class, 'event_id');
    }

    public function achievementType(): BelongsTo
    {
        return $this->belongsTo(CompetitionAchievementType::class, 'achievement_type_id');
    }

    public function studentLinks(): HasMany
    {
        return $this->hasMany(CompetitionParticipationStudent::class, 'participation_id');
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(MasterStudent::class, 'competition_participation_students', 'participation_id', 'student_id')
            ->withPivot(['created_by', 'updated_by', 'deleted_by', 'created_at', 'updated_at', 'deleted_at'])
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
