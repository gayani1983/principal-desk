<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationQuestion extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_questions';

    protected $fillable = [
        'evaluation_field_id',
        'question_code',
        'question_en',
        'question_si',
        'question_ta',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function field(): BelongsTo
    {
        return $this->belongsTo(EvaluationField::class, 'evaluation_field_id');
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(EvaluationQualitativeFeedback::class, 'evaluation_question_id');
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
