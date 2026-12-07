<?php

namespace App\Filament\Resources\ProdiProfileResource\Pages;

use App\Filament\Resources\ProdiProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProdiProfile extends EditRecord
{
    protected static string $resource = ProdiProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
