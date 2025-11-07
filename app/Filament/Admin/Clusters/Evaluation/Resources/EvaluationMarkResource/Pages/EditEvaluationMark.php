<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationMarkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationMark extends EditRecord
{
    protected static string $resource = EvaluationMarkResource::class;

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
