<?php

namespace App\Models;

use App\Models\Student\StudentAchievement;
use App\Models\Student\StudentHealthCheck;
use App\Models\Student\StudentMedicalProfile;
use App\Models\Student\StudentProject;
use App\Models\Student\StudentTransferHistory;
use App\Models\Student\StudentVaccination;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterStudent extends Model
{
    /** @use HasFactory<\Database\Factories\MasterStudentFactory> */
    use HasFactory;

    use SoftDeletes;

    protected $table = 'master_students';

    protected $fillable = [
        'admission_no',
        'nic_no',
        'email',
        'phone',
        'first_name_en',
        'first_name_ta',
        'first_name_si',
        'first_name_ta_ttf',
        'first_name_si_ttf',
        'last_name_en',
        'last_name_ta',
        'last_name_si',
        'last_name_ta_ttf',
        'last_name_si_ttf',
        'gender',
        'dob',
        'photo_url',
        'family_id',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'dob' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function family(): BelongsTo
    {
        return $this->belongsTo(MasterFamily::class, 'family_id');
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

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function studentAchievements(): HasMany
    {
        return $this->hasMany(StudentAchievement::class, 'student_id');
    }

    public function studentProjects(): HasMany
    {
        return $this->hasMany(StudentProject::class, 'student_id');
    }

    public function studentMedicalProfile(): HasOne
    {
        return $this->hasOne(StudentMedicalProfile::class, 'student_id');
    }

    public function studentVaccinations(): HasMany
    {
        return $this->hasMany(StudentVaccination::class, 'student_id');
    }

    public function studentTransferHistories(): HasMany
    {
        return $this->hasMany(StudentTransferHistory::class, 'student_id');
    }

    public function studentHealthChecks(): HasMany
    {
        return $this->hasMany(StudentHealthCheck::class, 'student_id');
    }
}
