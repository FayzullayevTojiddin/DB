<?php

namespace App\Filament\Resources\Fakultets\Pages;

use App\Filament\Resources\Fakultets\FakultetResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFakultet extends EditRecord
{
    protected static string $resource = FakultetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
