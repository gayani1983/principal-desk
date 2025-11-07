<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationScore extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_scores';

    protected $fillable = [
        'school_evaluation_id',
        'evaluation_indicator_id',
        'score',
        'evaluator_notes',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'score' => 'integer',
    ];

    public function schoolEvaluation(): BelongsTo
    {
        return $this->belongsTo(SchoolEvaluation::class, 'school_evaluation_id');
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(EvaluationIndicator::class, 'evaluation_indicator_id');
    }

    public function evidenceLinks(): HasMany
    {
        return $this->hasMany(EvaluationEvidenceLink::class, 'evaluation_score_id');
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
