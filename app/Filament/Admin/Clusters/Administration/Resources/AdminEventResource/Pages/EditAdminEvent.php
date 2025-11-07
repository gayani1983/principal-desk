<?php

namespace App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource\Pages;

use App\Filament\Admin\Clusters\Administration\Resources\AdminEventResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Auth;

class EditAdminEvent extends EditRecord
{
    protected static string $resource = AdminEventResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['updated_by'] = Auth::id();

        return $data;
    }
}
