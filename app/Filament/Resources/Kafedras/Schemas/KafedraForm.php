<?php

namespace App\Filament\Resources\Kafedras\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class KafedraForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Kafedra ma\'lumotlari')
                    ->schema([
                        Select::make('user_id')
                            ->label('Mudir')
                            ->relationship('user', 'name')
                            ->required(),
                        Select::make('fakultet_id')
                            ->label('Fakultet')
                            ->relationship('fakultet', 'title')
                            ->required(),
                        TextInput::make('title')
                            ->label('Nomi')
                            ->required(),
                    ]),
            ]);
    }
}
