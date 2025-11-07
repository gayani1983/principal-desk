<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterClub;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminClubAssignmentStaff extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_club_assignments_staff';

    protected $fillable = [
        'staff_id',
        'club_id',
        'academic_year_id',
        'role',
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

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class);
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(MasterClub::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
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
