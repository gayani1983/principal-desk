<?php

namespace App\Models\Finance;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class FinanceTransaction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'finance_transactions';

    protected $fillable = [
        'transaction_date',
        'finance_account_id',
        'fund_source_id',
        'type',
        'amount',
        'description_en',
        'description_ta_uni',
        'description_si_uni',
        'description_ta_ttf',
        'description_si_ttf',
        'payment_method_id',
        'reference_number',
        'staff_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(FinanceAccount::class, 'finance_account_id');
    }

    public function fundSource(): BelongsTo
    {
        return $this->belongsTo(FinanceFundSource::class, 'fund_source_id');
    }

    public function paymentMethod(): BelongsTo
    {
        return $this->belongsTo(FinancePaymentMethod::class, 'payment_method_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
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
