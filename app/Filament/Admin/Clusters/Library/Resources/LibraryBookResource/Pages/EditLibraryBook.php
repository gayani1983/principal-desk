<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLibraryBook extends EditRecord
{
    protected static string $resource = LibraryBookResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete book')
                ->modalDescription('This will remove the book and detach related copies.')
                ->color('danger'),
        ];
    }
}
