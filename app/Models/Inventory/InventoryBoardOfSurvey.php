<?php

namespace App\Models\Inventory;

use App\Models\MasterAcademicYear;
use App\Models\MasterSection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryBoardOfSurvey extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'inventory_board_of_surveys';

    protected $fillable = [
        'academic_year_id',
        'section_id',
        'survey_date',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'survey_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class, 'academic_year_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(MasterSection::class, 'section_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(InventoryBoardOfSurveyDetail::class, 'board_of_survey_id');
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
