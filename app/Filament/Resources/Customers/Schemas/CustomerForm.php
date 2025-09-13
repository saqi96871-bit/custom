<?php

namespace App\Filament\Resources\Customers\Schemas;

use Dom\Text;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                 TextInput::make('address')
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->required()

            ]);
    }
}
