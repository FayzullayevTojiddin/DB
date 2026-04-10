<?php

namespace App\Filament\Resources\EducationForms\Pages;

use App\Filament\Resources\EducationForms\EducationFormResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEducationForms extends ListRecords
{
    protected static string $resource = EducationFormResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
