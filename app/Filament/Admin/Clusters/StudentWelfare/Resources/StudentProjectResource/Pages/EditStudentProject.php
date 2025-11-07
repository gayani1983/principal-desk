<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditStudentProject extends EditRecord
{
    protected static string $resource = StudentProjectResource::class;

    protected ?string $heading = 'Edit Student Project';

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
