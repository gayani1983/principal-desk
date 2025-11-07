<?php

namespace App\Models\Curriculum;

use App\Models\Admin\AdminClassAllocation;
use App\Models\MasterAcademicYear;
use App\Models\MasterStaff;
use App\Models\MasterSubject;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class CurriculumActivityPlan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'curriculum_activity_plans';

    protected $fillable = [
        'teacher_id',
        'class_allocation_id',
        'subject_id',
        'academic_year_id',
        'term',
        'competency',
        'competency_level',
        'learning_outcome',
        'marks',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'marks' => 'float',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'teacher_id');
    }

    public function classAllocation(): BelongsTo
    {
        return $this->belongsTo(AdminClassAllocation::class, 'class_allocation_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class, 'subject_id');
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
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
