<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListCurriculumActivityPlans extends ListRecords
{
    protected static string $resource = CurriculumActivityPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
