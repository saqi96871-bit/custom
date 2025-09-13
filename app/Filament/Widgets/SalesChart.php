<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;

class SalesChart extends ChartWidget
{
    protected ?string $heading = 'Sales Chart';

    protected function getData(): array
    {
        $sales = Sale::selectRaw('MONTH(created_at) as month,SUM(total)as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        return [
            'datasets' => [
                [
                    'label' => 'Total sales',
                    'data' => $sales->values(),
                    'backgroundColor' => '#3b82f6',
                ],
            ],
            'labels' => $sales->keys()->map(function ($month) {
                return date('F', mktime(0, 0, 0, $month, 1));
            }),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
