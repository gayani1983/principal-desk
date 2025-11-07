<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditCurriculumClassRecord extends EditRecord
{
    protected static string $resource = CurriculumClassRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
