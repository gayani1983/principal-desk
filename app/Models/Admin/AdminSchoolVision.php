<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterSchool;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminSchoolVision extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_school_visions';

    protected $fillable = [
        'school_id',
        'academic_year_id',
        'vision_en',
        'vision_ta',
        'vision_si',
        'vision_ta_ttf',
        'vision_si_ttf',
        'mission_en',
        'mission_ta',
        'mission_si',
        'mission_ta_ttf',
        'mission_si_ttf',
        'motto_en',
        'motto_ta',
        'motto_si',
        'motto_ta_ttf',
        'motto_si_ttf',
        'logo_url',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeForSchool($query, int $schoolId)
    {
        return $query->where('school_id', $schoolId);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(MasterSchool::class);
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
