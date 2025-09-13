<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DailySalesChart extends ChartWidget
{
    protected ?string $heading = 'Daily Sales Chart';

    protected function getData(): array
    {
        $start = now()->startOfMonth();
        $end = now()->endofMonth();

        $period = CarbonPeriod::create($start, $end);

        $sales = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total_sales')
        )
            ->whereDate('created_at', '>=', now()->subDays(7))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('total_sales', 'date');

        $labels = [];

        foreach ($period as $date) {
            $formatted = $date->format('Y-m-d');
            $labels[] = $formatted;
            $data[] = $sales[$formatted] ?? 0;
        }
        return [
            'datasets' => [
                [
                    'label' => 'Sales',
                    'data' => $data,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
