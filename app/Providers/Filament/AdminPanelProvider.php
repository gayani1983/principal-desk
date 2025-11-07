<?php

namespace App\Providers\Filament;

use App\Filament\Admin\Clusters\Administration;
use App\Filament\Admin\Clusters\Attendance\Attendance as AttendanceCluster;
use App\Filament\Admin\Clusters\Competition\Competition as CompetitionCluster;
use App\Filament\Admin\Clusters\ComputerLab\ComputerLab as ComputerLabCluster;
use App\Filament\Admin\Clusters\Curriculum\Curriculum as CurriculumCluster;
use App\Filament\Admin\Clusters\Evaluation\Evaluation as EvaluationCluster;
use App\Filament\Admin\Clusters\Finance\Finance as FinanceCluster;
use App\Filament\Admin\Clusters\Library\Library as LibraryCluster;
use App\Filament\Admin\Clusters\Management\Management as ManagementCluster;
use App\Filament\Admin\Clusters\Master;
use App\Filament\Admin\Clusters\Plan\Plan as PlanCluster;
use App\Filament\Admin\Clusters\Projects as ProjectsCluster;
use App\Filament\Admin\Clusters\Reports\Reports as ReportsCluster;
use App\Filament\Admin\Clusters\ScienceLab\ScienceLab as ScienceLabCluster;
use App\Filament\Admin\Clusters\Seqi\Seqi as SeqiCluster;
use App\Filament\Admin\Clusters\StaffManagement\StaffManagement as StaffManagementCluster;
use App\Filament\Admin\Clusters\StudentWelfare\StudentWelfare as StudentWelfareCluster;
use Filament\Facades\Filament;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Navigation\NavigationItem;
use Filament\Pages\Page;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Resources\Resource;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->brandName('Principal Desk')
            ->topNavigation()
            ->sidebarFullyCollapsibleOnDesktop()
            ->maxContentWidth('full')
            ->colors([
                'primary' => Color::hex('#3b82f6'),
                'gray' => Color::Slate,
            ])
            ->font('Inter')
            ->darkMode(false)
            ->renderHook('panels::body.start', fn () => view('filament.admin.font'))
            ->discoverResources(in: app_path('Filament/Admin/Resources'), for: 'App\\Filament\\Admin\\Resources')
            ->discoverClusters(in: app_path('Filament/Admin/Clusters'), for: 'App\\Filament\\Admin\\Clusters')
            ->discoverPages(in: app_path('Filament/Admin/Pages'), for: 'App\\Filament\\Admin\\Pages')
            ->pages([
                \App\Filament\Admin\Pages\Dashboard::class,
            ])
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                $panel = Filament::getCurrentOrDefaultPanel();

                $makeNavigationItem = static function (string $componentClass) {
                    if (is_subclass_of($componentClass, Resource::class)) {
                        if (! $componentClass::shouldRegisterNavigation() || ! $componentClass::hasPage('index') || ! $componentClass::canAccess()) {
                            return null;
                        }
                    } elseif (is_subclass_of($componentClass, Page::class)) {
                        if (! $componentClass::shouldRegisterNavigation() || ! $componentClass::canAccess()) {
                            return null;
                        }
                    } else {
                        return null;
                    }

                    $item = NavigationItem::make($componentClass::getNavigationLabel())
                        ->icon($componentClass::getNavigationIcon())
                        ->activeIcon($componentClass::getActiveNavigationIcon())
                        ->url($componentClass::getNavigationUrl())
                        ->sort($componentClass::getNavigationSort() ?? PHP_INT_MAX);

                    if (method_exists($componentClass, 'getNavigationBadge')) {
                        $badge = $componentClass::getNavigationBadge();
                        if ($badge !== null) {
                            $item->badge(
                                (string) $badge,
                                method_exists($componentClass, 'getNavigationBadgeColor')
                                    ? $componentClass::getNavigationBadgeColor()
                                    : null,
                            );
                        }
                    }

                    if (method_exists($componentClass, 'getNavigationBadgeTooltip')) {
                        $tooltip = $componentClass::getNavigationBadgeTooltip();
                        if ($tooltip !== null) {
                            $item->badgeTooltip($tooltip);
                        }
                    }

                    if (method_exists($componentClass, 'getNavigationItemActiveRoutePattern')) {
                        $pattern = $componentClass::getNavigationItemActiveRoutePattern();
                        $item->isActiveWhen(static fn (): bool => request()->routeIs($pattern));
                    }

                    return $item;
                };

                $dashboardItem = $makeNavigationItem(\App\Filament\Admin\Pages\Dashboard::class);

                if ($dashboardItem) {
                    $builder->group(
                        NavigationGroup::make()
                            ->items([$dashboardItem]),
                    );
                }

                $clusterClasses = collect($panel?->getClusters() ?? []);

                $clusterNavigationItems = [];

                foreach ($clusterClasses as $clusterClass) {
                    if (! $clusterClass::canAccessClusteredComponents()) {
                        continue;
                    }

                    $item = $makeNavigationItem($clusterClass);

                    if (! $item) {
                        continue;
                    }

                    $clusterNavigationItems[$clusterClass] = $item;
                }

                $clusterGroups = [
                    'School Operations' => [
                        AttendanceCluster::class,
                        Administration::class,
                        Master::class,
                        StudentWelfareCluster::class,
                        StaffManagementCluster::class,
                        ManagementCluster::class,
                        PlanCluster::class,
                        FinanceCluster::class,
                        CurriculumCluster::class,
                        EvaluationCluster::class,
                    ],
                    'Support & Insights' => [
                        LibraryCluster::class,
                        ScienceLabCluster::class,
                        ComputerLabCluster::class,
                        CompetitionCluster::class,
                        ProjectsCluster::class,
                        ReportsCluster::class,
                        SeqiCluster::class,
                    ],
                ];

                foreach ($clusterGroups as $label => $clusterOrder) {
                    $items = collect();

                    foreach ($clusterOrder as $clusterClass) {
                        if (! array_key_exists($clusterClass, $clusterNavigationItems)) {
                            continue;
                        }

                        $items->push($clusterNavigationItems[$clusterClass]);
                        unset($clusterNavigationItems[$clusterClass]);
                    }

                    if ($items->isEmpty()) {
                        continue;
                    }

                    $builder->group(
                        NavigationGroup::make($label)
                            ->items($items->all())
                            ->collapsible(false),
                    );
                }

                if (! empty($clusterNavigationItems)) {
                    $fallbackItems = $clusterClasses
                        ->filter(fn (string $clusterClass): bool => array_key_exists($clusterClass, $clusterNavigationItems))
                        ->map(fn (string $clusterClass) => $clusterNavigationItems[$clusterClass])
                        ->values();

                    if ($fallbackItems->isNotEmpty()) {
                        $builder->group(
                            NavigationGroup::make('Other Modules')
                                ->items($fallbackItems->all())
                                ->collapsible(false),
                        );
                    }
                }

                return $builder;
            })
            ->discoverWidgets(in: app_path('Filament/Admin/Widgets'), for: 'App\\Filament\\Admin\\Widgets')
            ->widgets([
                \App\Filament\Admin\Widgets\AdminStatsOverview::class,
                \App\Filament\Admin\Widgets\QuickActions::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
