<?php

namespace App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource\Pages;

use App\Filament\Admin\Clusters\Reports\Resources\ReportGenerationJobResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewReportGenerationJob extends ViewRecord
{
    protected static string $resource = ReportGenerationJobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('download')
                ->label('Download')
                ->icon('heroicon-o-arrow-down-tray')
                ->visible(fn () => filled($this->record->storage_path))
                ->action(fn () => $this->downloadOutput()),
        ];
    }

    protected function downloadOutput(): void
    {
        // TODO: integrate storage download logic once renderers store files.
    }
}
