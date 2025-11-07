<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumClassRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCurriculumClassRecords extends ListRecords
{
    protected static string $resource = CurriculumClassRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
