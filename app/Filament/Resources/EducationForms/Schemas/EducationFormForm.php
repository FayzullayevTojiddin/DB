<?php

namespace App\Filament\Resources\EducationForms\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class EducationFormForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Ta\'lim shakli ma\'lumotlari')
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
