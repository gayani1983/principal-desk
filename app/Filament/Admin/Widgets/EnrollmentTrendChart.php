<?php

namespace App\Filament\Admin\Widgets;

use App\Models\MasterStudent;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Collection;

class EnrollmentTrendChart extends ChartWidget
{
    protected ?string $heading = 'Admissions Trend';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $start = now()->copy()->subMonths(5)->startOfMonth();

        $totals = MasterStudent::query()
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as period, COUNT(*) as aggregate')
            ->where('created_at', '>=', $start)
            ->groupBy('period')
            ->orderBy('period')
            ->pluck('aggregate', 'period');

        $labels = Collection::times(6, fn (int $i) => now()->copy()->subMonths(6 - $i)->format('Y-m'));

        $data = $labels->map(fn (string $period) => (int) ($totals[$period] ?? 0))->toArray();

        $labels = $labels->map(fn (string $period) => Carbon::createFromFormat('Y-m', $period)->format('M Y'))->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Admissions',
                    'data' => $data,
                    'borderColor' => '#3b82f6',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.2)',
                    'fill' => 'start',
                    'tension' => 0.35,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
