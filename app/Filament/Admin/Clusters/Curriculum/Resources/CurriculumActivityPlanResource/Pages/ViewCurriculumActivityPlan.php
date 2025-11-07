<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewCurriculumActivityPlan extends ViewRecord
{
    protected static string $resource = CurriculumActivityPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
