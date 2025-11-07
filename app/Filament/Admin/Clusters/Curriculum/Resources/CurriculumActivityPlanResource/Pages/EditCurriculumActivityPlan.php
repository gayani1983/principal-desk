<?php

namespace App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource\Pages;

use App\Filament\Admin\Clusters\Curriculum\Resources\CurriculumActivityPlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditCurriculumActivityPlan extends EditRecord
{
    protected static string $resource = CurriculumActivityPlanResource::class;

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
