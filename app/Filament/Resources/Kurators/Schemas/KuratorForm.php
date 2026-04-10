<?php

namespace App\Filament\Resources\Kurators\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KuratorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kurator ma\'lumotlari')
                    ->schema([
                        Select::make('user_id')
                            ->label('Foydalanuvchi')
                            ->relationship('user', 'name')
                            ->required(),
                        Select::make('kafedra_id')
                            ->label('Kafedra')
                            ->relationship('kafedra', 'title')
                            ->required(),
                        Select::make('position_id')
                            ->label('Lavozim')
                            ->relationship('position', 'title')
                            ->required(),
                    ]),
            ]);
    }
}
