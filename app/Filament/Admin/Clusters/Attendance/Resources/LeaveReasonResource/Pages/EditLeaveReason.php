<?php

namespace App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource\Pages;

use App\Filament\Admin\Clusters\Attendance\Resources\LeaveReasonResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditLeaveReason extends EditRecord
{
    protected static string $resource = LeaveReasonResource::class;

    protected ?string $heading = 'Edit Leave Reason';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
