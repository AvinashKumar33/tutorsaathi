<?php

namespace App\Filament\Resources\TuitionRequestResource\Pages;

use App\Filament\Resources\TuitionRequestResource;
use Filament\Resources\Pages\ListRecords;

class ListTuitionRequests extends ListRecords
{
    protected static string $resource = TuitionRequestResource::class;

    protected function getHeaderActions(): array
    {
        // Requests are created by students; admins only review and release.
        return [];
    }
}
