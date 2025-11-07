<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterDepartment;
use App\Models\MasterPost;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminStaffAssignment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_staff_assignments';

    protected $fillable = [
        'staff_id',
        'post_id',
        'academic_year_id',
        'department_id',
        'from_date',
        'to_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class);
    }

    public function post(): BelongsTo
    {
        return $this->belongsTo(MasterPost::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(MasterDepartment::class);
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
