<?php

namespace App\Filament\Resources\Students\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Shaxsiy ma\'lumotlar')
                    ->schema([
                        TextInput::make('last_name')
                            ->label('Familiya')
                            ->required(),
                        TextInput::make('first_name')
                            ->label('Ism')
                            ->required(),
                        TextInput::make('father_name')
                            ->label('Otasining ismi'),
                        DatePicker::make('birthday')
                            ->label("Tug'ilgan sana")
                            ->displayFormat('d.m.Y')
                            ->native(false)
                            ->maxDate(now()),
                        TextInput::make('sex')
                            ->label('Jinsi'),
                        TextInput::make('nationality')
                            ->label('Millati'),
                    ]),
                Section::make('O\'qish ma\'lumotlari')
                    ->schema([
                        Select::make('group_id')
                            ->label('Guruh')
                            ->relationship('group', 'title')
                            ->required(),
                        Select::make('user_id')
                            ->label('Foydalanuvchi')
                            ->relationship('user', 'name')
                            ->required(),
                        TextInput::make('status')
                            ->label('Holati')
                            ->required()
                            ->default('active'),
                    ]),
            ]);
    }
}
