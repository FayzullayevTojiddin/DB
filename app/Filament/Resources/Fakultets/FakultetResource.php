<?php

namespace App\Filament\Resources\Fakultets;

use App\Filament\Resources\Fakultets\Pages\CreateFakultet;
use App\Filament\Resources\Fakultets\Pages\EditFakultet;
use App\Filament\Resources\Fakultets\Pages\ListFakultets;
use App\Filament\Resources\Fakultets\Schemas\FakultetForm;
use App\Filament\Resources\Fakultets\Tables\FakultetsTable;
use App\Models\Fakultet;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FakultetResource extends Resource
{
    protected static ?string $model = Fakultet::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static UnitEnum|string|null $navigationGroup = "Ta'lim";

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Fakultet';

    protected static ?string $pluralModelLabel = 'Fakultetlar';

    protected static ?string $navigationLabel = 'Fakultetlar';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return FakultetForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FakultetsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFakultets::route('/'),
            'create' => CreateFakultet::route('/create'),
            'edit' => EditFakultet::route('/{record}/edit'),
        ];
    }
}
