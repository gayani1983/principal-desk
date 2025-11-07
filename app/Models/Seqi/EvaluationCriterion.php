<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationCriterion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_criteria';

    protected $fillable = [
        'evaluation_requirement_id',
        'criterion_code',
        'name_en',
        'name_si',
        'name_ta',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(EvaluationRequirement::class, 'evaluation_requirement_id');
    }

    public function indicators(): HasMany
    {
        return $this->hasMany(EvaluationIndicator::class, 'evaluation_criterion_id');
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
