<?php

namespace App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource\Pages;

use App\Filament\Admin\Clusters\Library\Resources\LibraryMemberResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLibraryMember extends EditRecord
{
    protected static string $resource = LibraryMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->requiresConfirmation()
                ->modalHeading('Delete library member')
                ->modalDescription('This will remove the member and loan history associations.')
                ->color('danger'),
        ];
    }
}
