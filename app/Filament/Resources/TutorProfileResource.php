<?php

namespace App\Filament\Resources;

use App\Enums\TeachingMode;
use App\Enums\TutorStatus;
use App\Filament\Resources\TutorProfileResource\Pages;
use App\Filament\Resources\TutorProfileResource\RelationManagers\DocumentsRelationManager;
use App\Models\AdminActivityLog;
use App\Models\TutorProfile;
use App\Notifications\TutorVerified;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Infolists\Components as Info;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Cache;

class TutorProfileResource extends Resource
{
    protected static ?string $model = TutorProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationGroup = 'Verification';

    protected static ?string $navigationLabel = 'Tutors';

    protected static ?string $recordTitleAttribute = 'slug';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', TutorStatus::Pending)->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        // Admins only adjust verification flags; tutors own the content.
        return $form->schema([
            Forms\Components\Select::make('status')
                ->options(collect(TutorStatus::cases())->mapWithKeys(
                    fn (TutorStatus $s) => [$s->value => $s->label()]
                ))
                ->required(),
            Forms\Components\Toggle::make('is_featured')
                ->helperText('Featured tutors are highlighted in listings.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Tutor')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('city.name')
                    ->label('City')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('teaching_mode')
                    ->badge()
                    ->formatStateUsing(fn (TeachingMode $state) => $state->label()),
                Tables\Columns\TextColumn::make('documents_count')
                    ->counts('documents')
                    ->label('Docs'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (TutorStatus $state) => $state->label())
                    ->color(fn (TutorStatus $state) => $state->color()),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean()
                    ->label('Featured'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registered')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(collect(TutorStatus::cases())->mapWithKeys(
                        fn (TutorStatus $s) => [$s->value => $s->label()]
                    ))
                    ->default(TutorStatus::Pending->value),
                Tables\Filters\SelectFilter::make('teaching_mode')
                    ->options(TeachingMode::options()),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('toggleFeatured')
                    ->label(fn (TutorProfile $record) => $record->is_featured ? 'Unfeature' : 'Feature')
                    ->icon('heroicon-o-star')
                    ->color(fn (TutorProfile $record) => $record->is_featured ? 'gray' : 'warning')
                    ->visible(fn (TutorProfile $record) => $record->status === TutorStatus::Approved)
                    ->action(fn (TutorProfile $record) => static::toggleFeatured($record)),
                Tables\Actions\Action::make('approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (TutorProfile $record) => $record->status !== TutorStatus::Approved)
                    ->requiresConfirmation()
                    ->action(fn (TutorProfile $record) => static::transition($record, TutorStatus::Approved)),
                Tables\Actions\Action::make('reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (TutorProfile $record) => $record->status !== TutorStatus::Rejected)
                    ->form([
                        Forms\Components\Textarea::make('reason')
                            ->label('Reason (shared with the tutor)')
                            ->maxLength(500),
                    ])
                    ->action(fn (TutorProfile $record, array $data) => static::transition($record, TutorStatus::Rejected, $data['reason'] ?? null)),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Info\Section::make('Tutor')
                ->columns(2)
                ->schema([
                    Info\TextEntry::make('user.name')->label('Name'),
                    Info\TextEntry::make('user.email')->label('Email'),
                    Info\TextEntry::make('user.phone')->label('Phone')->placeholder('—'),
                    Info\TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (TutorStatus $state) => $state->label())
                        ->color(fn (TutorStatus $state) => $state->color()),
                ]),
            Info\Section::make('Teaching details')
                ->columns(2)
                ->schema([
                    Info\TextEntry::make('headline')->placeholder('—'),
                    Info\TextEntry::make('qualification')->placeholder('—'),
                    Info\TextEntry::make('experience_years')->suffix(' years'),
                    Info\TextEntry::make('teaching_mode')->formatStateUsing(fn (TeachingMode $s) => $s->label()),
                    Info\TextEntry::make('board.name')->label('Board')->placeholder('—'),
                    Info\TextEntry::make('city.name')->label('City')->placeholder('—'),
                    Info\TextEntry::make('area')->placeholder('—'),
                    Info\TextEntry::make('availability_text')->label('Availability')->placeholder('—'),
                    Info\TextEntry::make('subjects.name')->label('Subjects')->badge(),
                    Info\TextEntry::make('classLevels.name')->label('Classes')->badge(),
                    Info\TextEntry::make('bio')->columnSpanFull()->placeholder('—'),
                ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [
            DocumentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTutorProfiles::route('/'),
            'view' => Pages\ViewTutorProfile::route('/{record}'),
            'edit' => Pages\EditTutorProfile::route('/{record}/edit'),
        ];
    }

    /**
     * Apply a verification decision: update status, audit it, and notify the tutor.
     */
    protected static function transition(TutorProfile $record, TutorStatus $status, ?string $reason = null): void
    {
        $record->update(['status' => $status]);

        // A tutor entering/leaving the approved set changes the sitemap.
        Cache::forget('sitemap.xml');

        AdminActivityLog::record(
            $status === TutorStatus::Approved ? 'tutor.approved' : 'tutor.rejected',
            $record,
            array_filter(['reason' => $reason]),
        );

        $record->user->notify(new TutorVerified($status, $reason));

        Notification::make()
            ->title('Tutor '.$status->label())
            ->success()
            ->send();
    }

    /**
     * Toggle the featured flag (highlights the tutor in listings/homepage).
     */
    protected static function toggleFeatured(TutorProfile $record): void
    {
        $record->update(['is_featured' => ! $record->is_featured]);

        AdminActivityLog::record(
            $record->is_featured ? 'tutor.featured' : 'tutor.unfeatured',
            $record,
        );

        Notification::make()
            ->title($record->is_featured ? 'Tutor featured' : 'Tutor unfeatured')
            ->success()
            ->send();
    }
}
