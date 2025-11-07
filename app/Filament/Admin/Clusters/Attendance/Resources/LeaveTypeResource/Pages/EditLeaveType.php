<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLeaveType extends EditRecord
{
    protected static string $resource = LeaveTypeResource::class;

    protected ?string $heading = 'Edit Leave Type';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
