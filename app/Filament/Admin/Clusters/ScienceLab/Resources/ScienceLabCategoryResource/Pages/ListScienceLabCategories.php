<?php

namespace App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource\Pages;

use App\Filament\Admin\Clusters\ScienceLab\Resources\ScienceLabCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListScienceLabCategories extends ListRecords
{
    protected static string $resource = ScienceLabCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
