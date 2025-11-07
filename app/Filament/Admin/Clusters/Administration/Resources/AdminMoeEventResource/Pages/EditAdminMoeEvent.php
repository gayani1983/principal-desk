<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminMoeEventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminMoeEvent extends EditRecord
{
    protected static string $resource = AdminMoeEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete event')
                ->modalDescription('This will soft-delete the MoE event record.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
