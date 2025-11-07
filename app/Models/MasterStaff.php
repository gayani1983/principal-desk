<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterStaff extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'master_staff';

    protected $fillable = [
        'emp_no',
        'nic_no',
        'email',
        'phone',
        'first_name_en',
        'first_name_ta',
        'first_name_si',
        'first_name_ta_ttf',
        'first_name_si_ttf',
        'last_name_en',
        'last_name_ta',
        'last_name_si',
        'last_name_ta_ttf',
        'last_name_si_ttf',
        'gender',
        'dob',
        'appointed_subject_id',
        'type_of_appointment',
        'photo_url',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'dob' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(MasterSubject::class, 'appointed_subject_id');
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
