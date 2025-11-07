<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCurriculumWorkPlans extends ListRecords
{
    protected static string $resource = CurriculumWorkPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
