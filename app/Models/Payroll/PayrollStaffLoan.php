<?php

namespace App\Models\Payroll;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollStaffLoan extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'payroll_staff_loans';

    protected $fillable = [
        'staff_id',
        'payroll_component_type_id',
        'total_loan_amount',
        'monthly_deduction_amount',
        'start_date',
        'end_date',
        'loan_account_number',
        'status',
        'remarks_en',
        'remarks_ta_uni',
        'remarks_si_uni',
        'remarks_ta_ttf',
        'remarks_si_ttf',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'total_loan_amount' => 'decimal:2',
        'monthly_deduction_amount' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function componentType(): BelongsTo
    {
        return $this->belongsTo(PayrollComponentType::class, 'payroll_component_type_id');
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
