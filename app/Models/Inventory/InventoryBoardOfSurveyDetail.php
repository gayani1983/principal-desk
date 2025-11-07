<?php

namespace App\Models\Inventory;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryBoardOfSurveyDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'inventory_board_of_survey_details';

    protected $fillable = [
        'board_of_survey_id',
        'item_master_id',
        'balance_by_ledger',
        'stock_in_hand',
        'surplus',
        'shortage',
        'note_en',
        'note_ta_uni',
        'note_si_uni',
        'note_ta_ttf',
        'note_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'balance_by_ledger' => 'decimal:2',
        'stock_in_hand' => 'decimal:2',
        'surplus' => 'decimal:2',
        'shortage' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function survey(): BelongsTo
    {
        return $this->belongsTo(InventoryBoardOfSurvey::class, 'board_of_survey_id');
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItemMaster::class, 'item_master_id');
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
