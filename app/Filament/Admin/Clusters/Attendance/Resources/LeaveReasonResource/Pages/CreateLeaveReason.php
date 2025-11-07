<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateLeaveReason extends CreateRecord
{
    protected static string $resource = LeaveReasonResource::class;

    protected ?string $heading = 'Create Leave Reason';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
