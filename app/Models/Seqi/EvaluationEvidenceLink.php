<?php

namespace App\Models\Seqi;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationEvidenceLink extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'evaluation_evidence_links';

    protected $fillable = [
        'evaluation_score_id',
        'linkable_module',
        'linkable_record_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'linkable_record_id' => 'integer',
    ];

    public function score(): BelongsTo
    {
        return $this->belongsTo(EvaluationScore::class, 'evaluation_score_id');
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
