<?php

namespace App\Filament\Resources\TuitionRequestResource\Pages;

use App\Filament\Resources\TuitionRequestResource;
use App\Models\TuitionRequest;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTuitionRequest extends ViewRecord
{
    protected static string $resource = TuitionRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('release')
                ->label('Release contact')
                ->icon('heroicon-o-lock-open')
                ->color('success')
                ->requiresConfirmation()
                ->modalDescription('This shares the student\'s full contact details with the tutor. This cannot be undone.')
                ->visible(fn (TuitionRequest $record) => ! $record->contact_released)
                ->action(fn (TuitionRequest $record) => TuitionRequestResource::release($record)),
        ];
    }
}
