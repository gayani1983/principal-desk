<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminMoeEvent extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_moe_events';

    protected $fillable = [
        'master_academic_year_id',
        'school_type',
        'start_date',
        'end_date',
        'title_en',
        'title_ta',
        'title_si',
        'title_ta_ttf',
        'title_si_ttf',
        'details_en',
        'details_ta',
        'details_si',
        'details_ta_ttf',
        'details_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'school_type' => 'string',
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'master_academic_year_id');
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
