<?php

namespace App\Models\Admin;

use App\Models\MasterAcademicYear;
use App\Models\MasterClub;
use App\Models\MasterResource;
use App\Models\MasterStaff;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminResourceAllocation extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_resource_allocations';

    protected $fillable = [
        'resource_id',
        'academic_year_id',
        'allocated_to_type',
        'allocated_to_id',
        'allocated_from',
        'allocated_to',
        'purpose',
        'status',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected $casts = [
        'allocated_from' => 'date',
        'allocated_to' => 'date',
    ];

    public function scopeForYear($query, int $academicYearId)
    {
        return $query->where('academic_year_id', $academicYearId);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'allocated');
    }

    public function resource(): BelongsTo
    {
        return $this->belongsTo(MasterResource::class);
    }

    public function academicYear(): BelongsTo
    {
        return $this->belongsTo(MasterAcademicYear::class);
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

    public function resolveAllocationTarget()
    {
        return match ($this->allocated_to_type) {
            'class' => AdminClassAllocation::find($this->allocated_to_id),
            'staff' => MasterStaff::find($this->allocated_to_id),
            'club' => MasterClub::find($this->allocated_to_id),
            'event' => AdminEvent::find($this->allocated_to_id),
            default => null,
        };
    }

    public function allocationLabel(): ?string
    {
        $target = $this->resolveAllocationTarget();

        if ($target instanceof AdminClassAllocation) {
            $name = $target->class_name ?: ($target->class_code ?? 'Class');
            $code = $target->class_code;

            return $code ? sprintf('%s (%s)', $name, $code) : $name;
        }

        if ($target instanceof MasterStaff) {
            $fullName = trim(($target->first_name_en ?? '').' '.($target->last_name_en ?? ''));

            return $fullName !== '' ? $fullName : ($target->emp_no ?? 'Staff');
        }

        if ($target instanceof MasterClub) {
            return $target->name_en ?? 'Club';
        }

        if ($target instanceof AdminEvent) {
            return $target->title ?? 'Event';
        }

        return null;
    }
}
