<?php

namespace App\Filament\Widgets;

use App\Models\SaleItem;
use Filament\Widgets\ChartWidget;

class ProductRevenueChart extends ChartWidget
{
    protected ?string $heading = 'Product Revenue Chart';

    protected function getData(): array
    {
        $revenues = SaleItem::with('product')
            ->selectRaw('product_id, SUM(quantity * price) as revenue')
            ->groupBy('product_id')
            ->get();

        $labels = $revenues->map(fn ($r) => $r->product?->name ?? 'Unknown')->toArray();
        $data   = $revenues->pluck('revenue')->toArray();

        $colors = collect($labels)->map(function () {
            return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        })->toArray();

        return [
            'datasets' => [
                [
                    'data' => $data,
                    'backgroundColor' => $colors, 
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
