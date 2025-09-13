<?php

namespace App\Filament\Resources\Saleitems\Pages;

use App\Filament\Resources\Saleitems\SaleitemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSaleitem extends EditRecord
{
    protected static string $resource = SaleitemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
