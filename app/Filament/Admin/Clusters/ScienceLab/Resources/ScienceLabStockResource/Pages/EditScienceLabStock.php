<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditScienceLabStock extends EditRecord
{
    protected static string $resource = ScienceLabStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete stock record')
                ->modalDescription('This will soft-delete the stock entry. Transaction history remains untouched.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
