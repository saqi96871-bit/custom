<?php

namespace App\Filament\Resources\Saleitems\Pages;

use App\Filament\Resources\Saleitems\SaleitemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSaleitems extends ListRecords
{
    protected static string $resource = SaleitemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
