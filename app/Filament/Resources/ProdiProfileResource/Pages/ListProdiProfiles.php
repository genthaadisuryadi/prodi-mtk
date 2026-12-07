<?php

namespace App\Filament\Resources\ProdiProfileResource\Pages;

use App\Filament\Resources\ProdiProfileResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListProdiProfiles extends ListRecords
{
    protected static string $resource = ProdiProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
