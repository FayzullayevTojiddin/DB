<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lavozim ma\'lumotlari')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nomi')
                            ->required(),
                        Textarea::make('description')
                            ->label('Tavsif')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
