<?php

namespace App\Filament\Resources\Fakultets\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FakultetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Fakultet ma\'lumotlari')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nomi')
                            ->required(),
                        Select::make('dekan_id')
                            ->label('Dekan')
                            ->relationship('dekan', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->user->name)
                            ->required(),
                    ]),
            ]);
    }
}
