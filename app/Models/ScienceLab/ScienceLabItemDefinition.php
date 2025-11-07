<?php

namespace App\Models\ScienceLab;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScienceLabItemDefinition extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'science_lab_item_definitions';

    protected $fillable = [
        'category_id',
        'name_en',
        'name_ta_uni',
        'name_si_uni',
        'name_ta_ttf',
        'name_si_ttf',
        'item_type',
        'measurement_unit_en',
        'measurement_unit_ta_uni',
        'measurement_unit_si_uni',
        'measurement_unit_ta_ttf',
        'measurement_unit_si_ttf',
        'is_perishable',
        'low_stock_threshold',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_perishable' => 'bool',
        'low_stock_threshold' => 'decimal:2',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(ScienceLabCategory::class, 'category_id');
    }

    public function stock(): HasMany
    {
        return $this->hasMany(ScienceLabStock::class, 'item_definition_id');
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
