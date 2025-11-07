<?php

namespace App\Models\Report;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportDefinition extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'report_definitions';

    protected $fillable = [
        'definition_code',
        'name_en',
        'name_ta',
        'name_si',
        'name_ta_ttf',
        'name_si_ttf',
        'description_en',
        'description_ta',
        'description_si',
        'description_ta_ttf',
        'description_si_ttf',
        'template_id',
        'data_source_class',
        'view_path_override',
        'default_params',
        'output_filename_pattern',
        'render_engine',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'default_params' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function template(): BelongsTo
    {
        return $this->belongsTo(ReportTemplate::class, 'template_id');
    }

    public function columns(): HasMany
    {
        return $this->hasMany(ReportDefinitionColumn::class, 'definition_id')->orderBy('order_no');
    }

    public function filters(): HasMany
    {
        return $this->hasMany(ReportDefinitionFilter::class, 'definition_id')->orderBy('order_no');
    }

    public function sorts(): HasMany
    {
        return $this->hasMany(ReportDefinitionSort::class, 'definition_id')->orderBy('order_no');
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(ReportGenerationJob::class, 'definition_id');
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
}
