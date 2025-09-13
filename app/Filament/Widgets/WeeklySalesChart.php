<?php

namespace App\Filament\Widgets;

use App\Models\Sale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class WeeklySalesChart extends ChartWidget
{
    protected ?string $heading = 'Weekly Sales Chart';

    protected function getData(): array
    {
        $sales = Sale::select(
            DB::raw('WEEK(created_at,1) as week'), // ISO-8601 week (start on Monday)
            DB::raw('SUM(total) as total')
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('week')
            ->orderBy('week')
            ->pluck('total', 'week');

        $labels = [];
        $data = [];

        for ($i = 1; $i <= 52; $i++) {
            $labels[] = "Week " . $i;
            $data[] = $sales[$i] ?? 0;
        }

        return [
            'datasets' => [
                [
                    'label' => 'weekly Sales in' . date('Y'),
                    'Data' => $data,
                    'backgroundColor' => '#10b981',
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
