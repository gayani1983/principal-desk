<?php

namespace App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource\Pages;

use App\Filament\Admin\Clusters\Evaluation\Resources\EvaluationSbaMarkResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditEvaluationSbaMark extends EditRecord
{
    protected static string $resource = EvaluationSbaMarkResource::class;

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
