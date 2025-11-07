<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabStockTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditScienceLabStockTransaction extends EditRecord
{
    protected static string $resource = ScienceLabStockTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete transaction log')
                ->modalDescription('This will remove the selected transaction from the audit history.')
                ->color('danger'),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
