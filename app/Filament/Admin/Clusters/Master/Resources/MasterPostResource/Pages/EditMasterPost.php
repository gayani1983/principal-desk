<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterPostResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterPostResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditMasterPost extends EditRecord
{
    protected static string $resource = MasterPostResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete post')
                ->modalDescription('This will soft-delete the record.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
