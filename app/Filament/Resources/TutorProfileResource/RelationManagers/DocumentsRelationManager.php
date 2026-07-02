<?php

namespace App\Filament\Resources\TutorProfileResource\RelationManagers;

use App\Enums\DocumentType;
use App\Enums\TutorStatus;
use App\Models\TutorDocument;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DocumentsRelationManager extends RelationManager
{
    protected static string $relationship = 'documents';

    protected static ?string $title = 'Verification documents';

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_name')
            ->columns([
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->formatStateUsing(fn (DocumentType $state) => $state->label()),
                Tables\Columns\TextColumn::make('original_name')
                    ->label('File'),
                Tables\Columns\TextColumn::make('size')
                    ->formatStateUsing(fn (?int $state) => $state ? round($state / 1024).' KB' : '—'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (TutorStatus $state) => $state->label())
                    ->color(fn (TutorStatus $state) => $state->color()),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Uploaded')
                    ->dateTime('d M Y'),
            ])
            ->headerActions([])
            ->actions([
                Tables\Actions\Action::make('download')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (TutorDocument $record) => route('admin.documents.download', $record))
                    ->openUrlInNewTab(),
            ]);
    }
}
