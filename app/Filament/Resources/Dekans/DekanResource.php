<?php

namespace App\Filament\Resources\Dekans;

use App\Filament\Resources\Dekans\Pages\CreateDekan;
use App\Filament\Resources\Dekans\Pages\EditDekan;
use App\Filament\Resources\Dekans\Pages\ListDekans;
use App\Filament\Resources\Dekans\Schemas\DekanForm;
use App\Filament\Resources\Dekans\Tables\DekansTable;
use App\Models\Dekan;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class DekanResource extends Resource
{
    protected static ?string $model = Dekan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBriefcase;

    protected static UnitEnum|string|null $navigationGroup = 'Xodimlar';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'Dekan';

    protected static ?string $pluralModelLabel = 'Dekanlar';

    protected static ?string $navigationLabel = 'Dekanlar';

    protected static ?string $recordTitleAttribute = null;

    public static function form(Schema $schema): Schema
    {
        return DekanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DekansTable::configure($table);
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
            'index' => ListDekans::route('/'),
            'create' => CreateDekan::route('/create'),
            'edit' => EditDekan::route('/{record}/edit'),
        ];
    }
}
