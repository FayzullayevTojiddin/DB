<?php

namespace App\Filament\Resources\EducationForms;

use App\Filament\Resources\EducationForms\Pages\CreateEducationForm;
use App\Filament\Resources\EducationForms\Pages\EditEducationForm;
use App\Filament\Resources\EducationForms\Pages\ListEducationForms;
use App\Filament\Resources\EducationForms\Schemas\EducationFormForm;
use App\Filament\Resources\EducationForms\Tables\EducationFormsTable;
use App\Models\EducationForm;
use BackedEnum;
use Filament\Resources\Resource;
use UnitEnum;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EducationFormResource extends Resource
{
    protected static ?string $model = EducationForm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static UnitEnum|string|null $navigationGroup = "Ta'lim";

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = "Ta'lim shakli";

    protected static ?string $pluralModelLabel = "Ta'lim shakllari";

    protected static ?string $navigationLabel = "Ta'lim shakllari";

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EducationFormForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EducationFormsTable::configure($table);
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
            'index' => ListEducationForms::route('/'),
            'create' => CreateEducationForm::route('/create'),
            'edit' => EditEducationForm::route('/{record}/edit'),
        ];
    }
}
