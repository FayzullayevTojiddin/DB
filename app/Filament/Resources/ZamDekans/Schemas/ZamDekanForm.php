<?php

namespace App\Filament\Resources\ZamDekans\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ZamDekanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dekan o\'rinbosari ma\'lumotlari')
                    ->schema([
                        Select::make('user_id')
                            ->label('Foydalanuvchi')
                            ->relationship('user', 'name')
                            ->required(),
                        Select::make('position_id')
                            ->label('Lavozim')
                            ->relationship('position', 'title')
                            ->required(),
                    ]),
            ]);
    }
}
