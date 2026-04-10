<?php

namespace App\Filament\Resources\Fakultets\Pages;

use App\Filament\Resources\Fakultets\FakultetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFakultets extends ListRecords
{
    protected static string $resource = FakultetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
