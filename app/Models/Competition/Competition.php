<?php

namespace App\Models\Competition;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Competition extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'competitions';

    protected $fillable = [
        'category_id',
        'name_en',
        'name_ta_uni',
        'name_si_uni',
        'name_ta_ttf',
        'name_si_ttf',
        'competition_level',
        'competition_type',
        'year',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'location_en',
        'location_ta_uni',
        'location_si_uni',
        'location_ta_ttf',
        'location_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'year' => 'int',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(CompetitionCategory::class, 'category_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(CompetitionEvent::class, 'competition_id');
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
