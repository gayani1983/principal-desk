<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveTypeResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLeaveType extends CreateRecord
{
    protected static string $resource = LeaveTypeResource::class;

    protected ?string $heading = 'Create Leave Type';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
