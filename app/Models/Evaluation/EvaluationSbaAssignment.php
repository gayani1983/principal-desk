<?php

namespace App\Models\Evaluation;

use App\Models\Admin\AdminClassAllocation;
use App\Models\MasterAcademicYear;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class EvaluationSbaAssignment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'academic_year_id',
        'class_allocation_id',
        'subject_id',
        'name',
        'description',
        'max_marks',
        'due_date',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'max_marks' => 'decimal:2',
        'due_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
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
        return $this->hasMany(EvaluationSbaMark::class, 'sba_assignment_id');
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
