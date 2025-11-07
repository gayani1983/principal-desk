<?php

namespace App\Models\ScienceLab;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScienceLabStock extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'science_lab_stock';

    protected $fillable = [
        'item_definition_id',
        'serial_or_asset_tag',
        'current_quantity',
        'status',
        'location_en',
        'location_ta_uni',
        'location_si_uni',
        'location_ta_ttf',
        'location_si_ttf',
        'purchase_date',
        'expiry_date',
        'notes_en',
        'notes_ta_uni',
        'notes_si_uni',
        'notes_ta_ttf',
        'notes_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'current_quantity' => 'decimal:2',
        'purchase_date' => 'date',
        'expiry_date' => 'date',
    ];

    public function itemDefinition(): BelongsTo
    {
        return $this->belongsTo(ScienceLabItemDefinition::class, 'item_definition_id');
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(ScienceLabStockTransaction::class, 'stock_id');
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
