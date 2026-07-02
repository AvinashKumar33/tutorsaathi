<?php

namespace App\Filament\Resources;

use App\Enums\RequestStatus;
use App\Enums\TeachingMode;
use App\Filament\Resources\TuitionRequestResource\Pages;
use App\Models\AdminActivityLog;
use App\Models\TuitionRequest;
use App\Notifications\ContactReleased;
use Filament\Infolists\Components as Info;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TuitionRequestResource extends Resource
{
    protected static ?string $model = TuitionRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $navigationGroup = 'Leads';

    protected static ?string $navigationLabel = 'Tuition Requests';

    /** Badge = requests awaiting contact release. */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('contact_released', false)
            ->whereIn('status', [RequestStatus::Pending->value, RequestStatus::Accepted->value])
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Student')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tutorProfile.user.name')
                    ->label('Tutor')
                    ->searchable(),
                Tables\Columns\TextColumn::make('subject.name')
                    ->label('Subject')
                    ->placeholder('—'),
                Tables\Columns\TextColumn::make('city.name')
                    ->label('City')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (RequestStatus $state) => $state->label())
                    ->color(fn (RequestStatus $state) => $state->color()),
                Tables\Columns\IconColumn::make('contact_released')
                    ->label('Released')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('contact_released')
                    ->label('Contact released'),
                Tables\Filters\SelectFilter::make('status')
                    ->options(RequestStatus::options()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('release')
                    ->label('Release contact')
                    ->icon('heroicon-o-lock-open')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalDescription('This shares the student\'s full contact details with the tutor. This cannot be undone.')
                    ->visible(fn (TuitionRequest $record) => ! $record->contact_released)
                    ->action(fn (TuitionRequest $record) => static::release($record)),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Info\Section::make('Student contact (admin only)')
                ->description('These details are hidden from the tutor until you release them.')
                ->columns(2)
                ->schema([
                    Info\TextEntry::make('student_name')->label('Student name'),
                    Info\TextEntry::make('parent_name')->label('Parent name')->placeholder('—'),
                    Info\TextEntry::make('phone')->label('Phone')->copyable(),
                    Info\TextEntry::make('email')->label('Email')->placeholder('—')->copyable(),
                    Info\TextEntry::make('message')->label('Message')->placeholder('—')->columnSpanFull(),
                ]),
            Info\Section::make('Request')
                ->columns(2)
                ->schema([
                    Info\TextEntry::make('tutorProfile.user.name')->label('Tutor'),
                    Info\TextEntry::make('subject.name')->label('Subject')->placeholder('—'),
                    Info\TextEntry::make('classLevel.name')->label('Class')->placeholder('—'),
                    Info\TextEntry::make('city.name')->label('City')->placeholder('—'),
                    Info\TextEntry::make('area')->placeholder('—'),
                    Info\TextEntry::make('mode')->formatStateUsing(fn (TeachingMode $state) => $state->label()),
                    Info\TextEntry::make('preferred_time')->placeholder('—'),
                    Info\TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (RequestStatus $state) => $state->label())
                        ->color(fn (RequestStatus $state) => $state->color()),
                ]),
            Info\Section::make('Release status')
                ->columns(2)
                ->schema([
                    Info\IconEntry::make('contact_released')->label('Released')->boolean(),
                    Info\TextEntry::make('released_at')->dateTime()->placeholder('—'),
                    Info\TextEntry::make('releasedBy.name')->label('Released by')->placeholder('—'),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTuitionRequests::route('/'),
            'view' => Pages\ViewTuitionRequest::route('/{record}'),
        ];
    }

    /**
     * Release the student's contact to the tutor: flag it, stamp who/when,
     * audit it, and notify the tutor.
     */
    public static function release(TuitionRequest $record): void
    {
        $record->update([
            'contact_released' => true,
            'released_at' => now(),
            'released_by' => auth()->id(),
        ]);

        AdminActivityLog::record('lead.released', $record, [
            'tutor_profile_id' => $record->tutor_profile_id,
        ]);

        $record->tutorProfile->user->notify(new ContactReleased($record));

        Notification::make()->title('Contact released to tutor')->success()->send();
    }
}
