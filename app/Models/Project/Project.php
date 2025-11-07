<?php

namespace App\Models\Project;

use App\Models\MasterAcademicYear;
use App\Models\MasterStaff;
use App\Models\Plan\PlanActivity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'projects_main';

    protected $fillable = [
        'master_academic_year_id',
        'plan_activity_id',
        'project_lead_staff_id',
        'title_en',
        'title_ta_uni',
        'title_si_uni',
        'title_ta_ttf',
        'title_si_ttf',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'start_date',
        'completion_date',
        'status',
        'participation_mode',
        'participant_category',
        'gantt_chart_json',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'completion_date' => 'date',
        'gantt_chart_json' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'master_academic_year_id');
    }

    public function activity(): BelongsTo
    {
        return $this->belongsTo(PlanActivity::class, 'plan_activity_id');
    }

    public function leadStaff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'project_lead_staff_id');
    }

    public function budgets(): HasMany
    {
        return $this->hasMany(ProjectBudget::class, 'project_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(ProjectReport::class, 'project_id');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class, 'project_id');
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
