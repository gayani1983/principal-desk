<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationQualitativeFeedback extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_qualitative_feedback';

    protected $fillable = [
        'school_evaluation_id',
        'evaluation_question_id',
        'areas_to_be_developed',
        'future_actions',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function schoolEvaluation(): BelongsTo
    {
        return $this->belongsTo(SchoolEvaluation::class, 'school_evaluation_id');
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(EvaluationQuestion::class, 'evaluation_question_id');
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
