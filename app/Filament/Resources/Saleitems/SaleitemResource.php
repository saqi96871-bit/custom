<?php

namespace App\Filament\Resources\Saleitems;

use App\Filament\Resources\Saleitems\Pages\CreateSaleitem;
use App\Filament\Resources\Saleitems\Pages\EditSaleitem;
use App\Filament\Resources\Saleitems\Pages\ListSaleitems;
use App\Filament\Resources\Saleitems\Schemas\SaleitemForm;
use App\Filament\Resources\Saleitems\Tables\SaleitemsTable;
use App\Models\Saleitem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SaleitemResource extends Resource
{
    protected static ?string $model = Saleitem::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Saleitem';

    public static function form(Schema $schema): Schema
    {
        return SaleitemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SaleitemsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSaleitems::route('/'),
            'create' => CreateSaleitem::route('/create'),
            'edit' => EditSaleitem::route('/{record}/edit'),
        ];
    }
}
