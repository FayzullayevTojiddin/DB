<?php

namespace App\Filament\Resources\Groups\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Guruh ma\'lumotlari')
                    ->schema([
                        TextInput::make('title')
                            ->label('Nomi')
                            ->required(),
                        Select::make('fakultet_id')
                            ->label('Fakultet')
                            ->relationship('fakultet', 'title')
                            ->required(),
                    ]),
                Section::make('Bog\'lanishlar')
                    ->schema([
                        Select::make('direction_id')
                            ->label("Yo'nalish")
                            ->relationship('direction', 'title')
                            ->required(),
                        Select::make('kurator_id')
                            ->label('Kurator')
                            ->relationship('kurator', 'id')
                            ->getOptionLabelFromRecordUsing(fn ($record) => $record->user->name)
                            ->required(),
                    ]),
            ]);
    }
}
