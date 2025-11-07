<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveApplicationResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLeaveApplication extends CreateRecord
{
    protected static string $resource = LeaveApplicationResource::class;

    protected ?string $heading = 'Create Leave Application';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        if (($data['application_status'] ?? 'pending') !== 'approved') {
            $data['approved_by_staff_id'] = null;
        }

        return $data;
    }

    protected function afterCreate(): void
    {
        parent::afterCreate();

        LeaveApplicationResource::syncStaffAttendanceRecords($this->record);
    }
}
