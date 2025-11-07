<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabItemDefinitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditScienceLabItemDefinition extends EditRecord
{
    protected static string $resource = ScienceLabItemDefinitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete item definition')
                ->modalDescription('This will soft-delete the item template and unlink related stock entries.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
