<?php

namespace App\Filament\Widgets;

use App\Enums\RequestStatus;
use App\Models\TuitionRequest;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestTuitionRequests extends BaseWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Latest tuition requests';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                TuitionRequest::query()->latest()->limit(8)
            )
            ->columns([
                Tables\Columns\TextColumn::make('student_name')->label('Student'),
                Tables\Columns\TextColumn::make('tutorProfile.user.name')->label('Tutor'),
                Tables\Columns\TextColumn::make('subject.name')->label('Subject')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (RequestStatus $state) => $state->label())
                    ->color(fn (RequestStatus $state) => $state->color()),
                Tables\Columns\IconColumn::make('contact_released')->label('Released')->boolean(),
                Tables\Columns\TextColumn::make('created_at')->label('Received')->since(),
            ])
            ->paginated(false);
    }
}
