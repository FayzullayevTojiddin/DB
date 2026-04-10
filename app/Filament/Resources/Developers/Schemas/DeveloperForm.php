<?php

namespace App\Filament\Resources\Developers\Schemas;

use App\Enums\ApiPermission;
use App\Models\Developer;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DeveloperForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Asosiy ma\'lumotlar')
                    ->schema([
                        Select::make('user_id')
                            ->label('Foydalanuvchi')
                            ->relationship('user', 'name')
                            ->required(),
                        TextInput::make('name')
                            ->label('Ilova nomi')
                            ->required(),
                        TextInput::make('api_key')
                            ->label('API kalit')
                            ->default(fn () => Developer::generateApiKey())
                            ->required()
                            ->readOnly()
                            ->helperText('Avtomatik yaratiladi.'),
                    ]),
                Section::make('Ruxsatlar')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('API ruxsatlari')
                            ->options(collect(ApiPermission::cases())->mapWithKeys(fn ($p) => [$p->value => $p->label()]))
                            ->columns(2),
                    ]),
            ]);
    }
}
