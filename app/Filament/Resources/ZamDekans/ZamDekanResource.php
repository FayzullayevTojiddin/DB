<?php

namespace App\Filament\Resources\ZamDekans;

use App\Filament\Resources\ZamDekans\Pages\CreateZamDekan;
use App\Filament\Resources\ZamDekans\Pages\EditZamDekan;
use App\Filament\Resources\ZamDekans\Pages\ListZamDekans;
use App\Filament\Resources\ZamDekans\Schemas\ZamDekanForm;
use App\Filament\Resources\ZamDekans\Tables\ZamDekansTable;
use App\Models\ZamDekan;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ZamDekanResource extends Resource
{
    protected static ?string $model = ZamDekan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static UnitEnum|string|null $navigationGroup = 'Xodimlar';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'Dekan o\'rinbosari';

    protected static ?string $pluralModelLabel = 'Dekan o\'rinbosarlari';

    protected static ?string $navigationLabel = 'Dekan o\'rinbosarlari';

    protected static ?string $recordTitleAttribute = null;

    public static function form(Schema $schema): Schema
    {
        return ZamDekanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZamDekansTable::configure($table);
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
            'index' => ListZamDekans::route('/'),
            'create' => CreateZamDekan::route('/create'),
            'edit' => EditZamDekan::route('/{record}/edit'),
        ];
    }
}
