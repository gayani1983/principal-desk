<?php

namespace App\Models\Payroll;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollComponentType extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'payroll_component_types';

    protected $fillable = [
        'component_code',
        'name_en',
        'name_ta_uni',
        'name_si_uni',
        'name_ta_ttf',
        'name_si_ttf',
        'type',
        'is_loan_type',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'is_loan_type' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function staffLoans(): HasMany
    {
        return $this->hasMany(PayrollStaffLoan::class, 'payroll_component_type_id');
    }

    public function paysheetDetails(): HasMany
    {
        return $this->hasMany(PayrollPaysheetDetail::class, 'payroll_component_type_id');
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
