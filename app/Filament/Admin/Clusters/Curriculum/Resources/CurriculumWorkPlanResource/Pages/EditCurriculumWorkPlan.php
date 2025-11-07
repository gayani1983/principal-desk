<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumWorkPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditCurriculumWorkPlan extends EditRecord
{
    protected static string $resource = CurriculumWorkPlanResource::class;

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
