<?php

namespace App\Models\Payroll;

use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollPaysheet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'payroll_paysheets';

    protected $fillable = [
        'staff_id',
        'paysheetno',
        'salary_year',
        'salary_month',
        'gross_salary',
        'total_deductions',
        'net_salary',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'salary_year' => 'integer',
        'salary_month' => 'integer',
        'gross_salary' => 'decimal:2',
        'total_deductions' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function staff(): BelongsTo
    {
        return $this->belongsTo(MasterStaff::class, 'staff_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(PayrollPaysheetDetail::class, 'payroll_paysheet_id');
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
