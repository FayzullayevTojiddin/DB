<?php

namespace App\Filament\Resources\Directions\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class DirectionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asosiy ma\'lumotlar')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nomi')
                            ->required(),
                        TextInput::make('code')
                            ->label('Kod')
                            ->required(),
                    ]),
                Section::make('Ta\'lim sozlamalari')
                    ->schema([
                        Select::make('education_level_id')
                            ->label("Ta'lim darajasi")
                            ->relationship('educationLevel', 'title')
                            ->required(),
                        Select::make('education_form_id')
                            ->label("Ta'lim shakli")
                            ->relationship('educationForm', 'title')
                            ->required(),
                    ]),
                Section::make('Qo\'shimcha')
                    ->schema([
                        Textarea::make('description')
                            ->label('Tavsif')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
