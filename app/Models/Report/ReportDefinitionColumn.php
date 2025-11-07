<?php

namespace App\Models\Report;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReportDefinitionColumn extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'report_definition_columns';

    protected $fillable = [
        'definition_id',
        'field_key',
        'label_en',
        'label_ta',
        'label_si',
        'label_ta_ttf',
        'label_si_ttf',
        'visible',
        'order_no',
        'width_mm',
        'align',
        'format',
        'options_json',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'visible' => 'boolean',
        'options_json' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function definition(): BelongsTo
    {
        return $this->belongsTo(ReportDefinition::class, 'definition_id');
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
