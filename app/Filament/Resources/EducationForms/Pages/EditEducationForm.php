<?php

namespace App\Filament\Resources\EducationForms\Pages;

use App\Filament\Resources\EducationForms\EducationFormResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEducationForm extends EditRecord
{
    protected static string $resource = EducationFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
