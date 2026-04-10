<?php

namespace App\Filament\Resources\ZamDekans\Pages;

use App\Filament\Resources\ZamDekans\ZamDekanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditZamDekan extends EditRecord
{
    protected static string $resource = ZamDekanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
