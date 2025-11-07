<?php

namespace App\Filament\Admin\Clusters;

use Filament\Clusters\Cluster;
use Filament\Navigation\NavigationItem;

abstract class BaseCluster extends Cluster
{
    /**
     * @return array<\Filament\Navigation\NavigationItem>
     */
    public function getSubNavigation(): array
    {
        $items = parent::getSubNavigation();

        $groupDefinitions = config('filament-navigation.clusters.'.static::class, []);

        if (empty($groupDefinitions)) {
            return $items;
        }

        $itemsCollection = collect($items);

        $nonNavigationEntries = $itemsCollection
            ->reject(fn ($item) => $item instanceof NavigationItem)
            ->values()
            ->all();

        $navigationItems = $itemsCollection
            ->filter(fn ($item) => $item instanceof NavigationItem)
            ->values();

        $itemsByLabel = $navigationItems
            ->keyBy(fn (NavigationItem $item): string => $item->getLabel());

        $groupedItems = [];
        $position = 0;

        foreach (collect($groupDefinitions)->sortBy(
            fn (array $definition, int $index): array => [
                $definition['sort'] ?? PHP_INT_MAX,
                $definition['label'] ?? $index,
            ],
        ) as $definition) {
            if (! isset($definition['label'])) {
                continue;
            }

            $groupLabel = $definition['label'];
            $childItems = collect($definition['items'] ?? [])
                ->map(function (string $componentClass) use ($itemsByLabel) {
                    $label = $componentClass::getNavigationLabel();

                    if (! $itemsByLabel->has($label)) {
                        return null;
                    }

                    return $itemsByLabel->pull($label);
                })
                ->filter()
                ->sort(function (NavigationItem $a, NavigationItem $b): int {
                    $aSort = $a->getSort();
                    $bSort = $b->getSort();

                    $aSort = $aSort === -1 ? PHP_INT_MAX : $aSort;
                    $bSort = $bSort === -1 ? PHP_INT_MAX : $bSort;

                    if ($aSort === $bSort) {
                        return strcasecmp($a->getLabel(), $b->getLabel());
                    }

                    return $aSort <=> $bSort;
                })
                ->values();

            if ($childItems->isEmpty()) {
                continue;
            }

            foreach ($childItems as $index => $childItem) {
                $childItem
                    ->group($groupLabel)
                    ->sort($position++);

                $groupedItems[] = $childItem;
            }
        }

        if ($itemsByLabel->isNotEmpty()) {
            foreach ($itemsByLabel->values() as $index => $remainingItem) {
                $remainingItem
                    ->group('Other')
                    ->sort($position++);

                $groupedItems[] = $remainingItem;
            }
        }

        return [
            ...$groupedItems,
            ...$nonNavigationEntries,
        ];
    }
}
