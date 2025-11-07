<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationRequirement extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_requirements';

    protected $fillable = [
        'evaluation_standard_id',
        'description_en',
        'description_si',
        'description_ta',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function standard(): BelongsTo
    {
        return $this->belongsTo(EvaluationStandard::class, 'evaluation_standard_id');
    }

    public function criteria(): HasMany
    {
        return $this->hasMany(EvaluationCriterion::class, 'evaluation_requirement_id');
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
