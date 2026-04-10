<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Shaxsiy ma\'lumotlar')
                    ->schema([
                        TextInput::make('name')
                            ->label('Ism')
                            ->required(),
                        TextInput::make('email')
                            ->label('Elektron pochta')
                            ->email()
                            ->required(),
                    ]),
                Section::make('Tizim ma\'lumotlari')
                    ->schema([
                        Select::make('role')
                            ->label('Rol')
                            ->options(collect(UserRole::cases())->mapWithKeys(fn ($role) => [$role->value => $role->label()]))
                            ->required()
                            ->default(UserRole::User->value),
                        TextInput::make('password')
                            ->label('Parol')
                            ->password()
                            ->required(),
                    ]),
            ]);
    }
}
