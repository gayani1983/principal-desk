<?php

namespace App\Models\Inventory;

use App\Models\MasterSection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryStockLevel extends Model
{
    use HasFactory;

    protected $table = 'inventory_stock_levels';

    protected $fillable = [
        'item_master_id',
        'section_id',
        'current_quantity',
        'reorder_level',
    ];

    protected $casts = [
        'current_quantity' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItemMaster::class, 'item_master_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(MasterSection::class, 'section_id');
    }
}
