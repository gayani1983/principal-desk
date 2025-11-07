<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditScienceLabCategory extends EditRecord
{
    protected static string $resource = ScienceLabCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete lab category')
                ->modalDescription('This will soft-delete the category and detach related item definitions.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
