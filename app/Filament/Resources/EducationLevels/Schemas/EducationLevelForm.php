<?php

namespace App\Filament\Resources\EducationLevels\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EducationLevelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ta\'lim darajasi ma\'lumotlari')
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
