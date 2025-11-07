<?php

namespace App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource\Pages;

use App\Filament\Admin\Clusters\StudentWelfare\Resources\StudentProjectResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Auth;

class CreateStudentProject extends CreateRecord
{
    protected static string $resource = StudentProjectResource::class;

    protected ?string $heading = 'Add Student Project';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
