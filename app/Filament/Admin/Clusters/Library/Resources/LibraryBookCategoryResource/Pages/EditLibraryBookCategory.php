<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryBookCategoryResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryBookCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLibraryBookCategory extends EditRecord
{
    protected static string $resource = LibraryBookCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete book category')
                ->modalDescription('This will remove the category and detach it from books.')
                ->color('danger'),
        ];
    }
}
