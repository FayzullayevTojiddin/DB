<?php

namespace App\Filament\Resources\ZamDekans\Pages;

use App\Filament\Resources\ZamDekans\ZamDekanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListZamDekans extends ListRecords
{
    protected static string $resource = ZamDekanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
