<?php

namespace App\Models\Evaluation;

use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationSbaMark extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'sba_assignment_id',
        'student_id',
        'marks',
        'remarks',
        'submission_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'submission_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(EvaluationSbaAssignment::class, 'sba_assignment_id');
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(MasterStudent::class, 'student_id');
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
