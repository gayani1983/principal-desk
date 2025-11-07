<?php

namespace App\Models\Payroll;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class PayrollPaysheetDetail extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'payroll_paysheet_details';

    protected $fillable = [
        'payroll_paysheet_id',
        'payroll_component_type_id',
        'amount',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    public function paysheet(): BelongsTo
    {
        return $this->belongsTo(PayrollPaysheet::class, 'payroll_paysheet_id');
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
