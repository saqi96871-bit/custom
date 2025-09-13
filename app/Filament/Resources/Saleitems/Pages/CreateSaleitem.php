<?php

namespace App\Filament\Resources\Saleitems\Pages;

use App\Filament\Resources\Saleitems\SaleitemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSaleitem extends CreateRecord
{
    protected static string $resource = SaleitemResource::class;

      protected function getRedirectUrl(): string
     {
        return $this->getResource()::getUrl('index');
     }

}
