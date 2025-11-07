<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCurriculumClassRecord extends ViewRecord
{
    protected static string $resource = CurriculumClassRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
