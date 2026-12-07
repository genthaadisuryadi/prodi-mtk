<?php

namespace App\Filament\Resources\GraduateProfileResource\Pages;

use App\Filament\Resources\GraduateProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditGraduateProfile extends EditRecord
{
    protected static string $resource = GraduateProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
