<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminMinistryCircularLog extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_ministry_circular_logs';

    protected $fillable = [
        'master_academic_year_id',
        'circular_number',
        'school_type',
        'status',
        'replaced_circular_log_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'school_type' => 'string',
        'status' => 'string',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'master_academic_year_id');
    }

    public function replacedCircular(): BelongsTo
    {
        return $this->belongsTo(self::class, 'replaced_circular_log_id');
    }

    public function terms(): HasMany
    {
        return $this->hasMany(AdminAcademicTerm::class, 'circular_log_id');
    }

    public function holidays(): HasMany
    {
        return $this->hasMany(AdminHoliday::class, 'circular_log_id');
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
