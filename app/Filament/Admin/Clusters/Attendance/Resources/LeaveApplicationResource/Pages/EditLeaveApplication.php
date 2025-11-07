<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLeaveApplication extends EditRecord
{
    protected static string $resource = LeaveApplicationResource::class;

    protected ?string $heading = 'Edit Leave Application';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        if (($data['application_status'] ?? 'pending') !== 'approved') {
            $data['approved_by_staff_id'] = null;
        }

        return $data;
    }

    protected function afterSave(): void
    {
        parent::afterSave();

        LeaveApplicationResource::syncStaffAttendanceRecords($this->record);
    }
}
