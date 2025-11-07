<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCopyResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLibraryBookCopy extends EditRecord
{
    protected static string $resource = LibraryBookCopyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete book copy')
                ->modalDescription('This will remove the copy and any lending history.')
                ->color('danger'),
        ];
    }
}
