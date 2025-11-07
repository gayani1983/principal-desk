<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Resources\Pages\ViewRecord;

class ViewMasterSchool extends ViewRecord
{
    protected static string $resource = MasterSchoolResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\EditAction::make(),
            Action::make('print')
                ->label('Print')
                ->icon('heroicon-o-printer')
                ->color('primary')
                ->button()
                ->action(function (): void {
                    // Emit a Livewire event (works across Filament / Livewire versions)
                    $this->emit('filament:print-document');
                }),
        ];
    }
}
