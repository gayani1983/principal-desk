<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SchoolEvaluation extends Model
{
    use HasFactory;
    use SoftDeletes;

    public const TYPE_INTERNAL = 'internal';

    public const TYPE_EXTERNAL = 'external';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_COMPLETED = 'completed';

    public const STATUS_APPROVED = 'approved';

    protected $table = 'school_evaluations';

    protected $fillable = [
        'year',
        'evaluation_type',
        'status',
        'final_seqi_score',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'year' => 'integer',
        'final_seqi_score' => 'decimal:2',
    ];

    public function scores(): HasMany
    {
        return $this->hasMany(EvaluationScore::class, 'school_evaluation_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(EvaluationQualitativeFeedback::class, 'school_evaluation_id');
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
