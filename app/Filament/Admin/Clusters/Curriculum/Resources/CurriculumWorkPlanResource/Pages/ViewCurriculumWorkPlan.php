<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCurriculumWorkPlan extends ViewRecord
{
    protected static string $resource = CurriculumWorkPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
