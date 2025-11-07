<?php

namespace App\Models\Evaluation;

use App\Models\Admin\AdminClassAllocation;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationExamSchedule extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'exam_id',
        'class_allocation_id',
        'subject_id',
        'exam_date',
        'start_time',
        'end_time',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'exam_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(EvaluationExam::class, 'exam_id');
    }

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class, 'subject_id');
    }

    public function marks(): HasMany
    {
        return $this->hasMany(EvaluationMark::class, 'exam_schedule_id');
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
