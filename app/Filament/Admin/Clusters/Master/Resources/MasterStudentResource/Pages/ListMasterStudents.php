<?php

namespace App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource\Pages;

use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMasterStudents extends ListRecords
{
    protected static string $resource = MasterStudentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
