<?php

namespace App\Filament\Resources\TutorProfileResource\Pages;

use App\Filament\Resources\TutorProfileResource;
use Filament\Resources\Pages\ListRecords;

class ListTutorProfiles extends ListRecords
{
    protected static string $resource = TutorProfileResource::class;

    protected function getHeaderActions(): array
    {
        // Tutors self-register; admins only verify, so no create button.
        return [];
    }
}
