<?php

namespace App\Filament\Admin\Widgets;

use App\Filament\Admin\Clusters\Master\Resources\MasterDepartmentResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterSchoolResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterStaffResource;
use App\Filament\Admin\Clusters\Master\Resources\MasterStudentResource;
use Filament\Widgets\Widget;

class QuickActions extends Widget
{
    protected string $view = 'filament.widgets.quick-actions';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function getViewData(): array
    {
        return [
            'shortcuts' => [
                [
                    'label' => 'Add School',
                    'description' => 'Register a new school profile',
                    'icon' => 'heroicon-o-home-modern',
                    'url' => MasterSchoolResource::getUrl('create'),
                ],
                [
                    'label' => 'Add Department',
                    'description' => 'Create a department and assign staff later',
                    'icon' => 'heroicon-o-building-office',
                    'url' => MasterDepartmentResource::getUrl('create'),
                ],
                [
                    'label' => 'Add Staff Member',
                    'description' => 'Capture teacher or admin staff details',
                    'icon' => 'heroicon-o-user-plus',
                    'url' => MasterStaffResource::getUrl('create'),
                ],
                [
                    'label' => 'Add Student',
                    'description' => 'Enrol a student and link them to a family',
                    'icon' => 'heroicon-o-academic-cap',
                    'url' => MasterStudentResource::getUrl('create'),
                ],
            ],
        ];
    }
}
