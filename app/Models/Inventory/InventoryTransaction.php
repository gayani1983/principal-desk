<?php

namespace App\Models\Inventory;

use App\Models\MasterSection;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryTransaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'inventory_transactions';

    protected $fillable = [
        'item_master_id',
        'section_id',
        'transaction_date',
        'transaction_type',
        'quantity',
        'voucher_no',
        'ledger_book_no',
        'ledger_page_no',
        'from_whom_received',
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
        'transaction_date' => 'date',
        'quantity' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function item(): BelongsTo
    {
        return $this->belongsTo(InventoryItemMaster::class, 'item_master_id');
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(MasterSection::class, 'section_id');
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
