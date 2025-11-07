<?php

namespace App\Models\Admin;

use App\Models\MasterClub;
use App\Models\MasterStaff;
use App\Models\MasterStudent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdminEventParticipant extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'admin_event_participants';

    protected $fillable = [
        'event_id',
        'participant_type',
        'participant_id',
        'role',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function event(): BelongsTo
    {
        return $this->belongsTo(AdminEvent::class);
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

    public function resolveParticipant()
    {
        return match ($this->participant_type) {
            'staff' => MasterStaff::find($this->participant_id),
            'student' => MasterStudent::find($this->participant_id),
            'club' => MasterClub::find($this->participant_id),
            default => null,
        };
    }

    public function participantDisplayName(): ?string
    {
        $participant = $this->resolveParticipant();

        if ($participant instanceof MasterStaff) {
            $fullName = trim(($participant->first_name_en ?? '').' '.($participant->last_name_en ?? ''));

            return $fullName !== '' ? $fullName : ($participant->emp_no ?? 'Staff');
        }

        if ($participant instanceof MasterStudent) {
            $fullName = trim(($participant->first_name_en ?? '').' '.($participant->last_name_en ?? ''));

            if ($fullName !== '') {
                return $fullName;
            }

            $admissionNumber = $participant->admission_no ?? null;

            return $admissionNumber ? strtoupper($admissionNumber) : 'Student';
        }

        if ($participant instanceof MasterClub) {
            return $participant->name_en ?? 'Club';
        }

        return null;
    }
}
