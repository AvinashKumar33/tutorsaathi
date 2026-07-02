<?php

namespace App\Filament\Resources;

use App\Enums\ReviewStatus;
use App\Filament\Resources\ReviewResource\Pages;
use App\Models\AdminActivityLog;
use App\Models\Review;
use App\Services\RatingService;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ReviewResource extends Resource
{
    protected static ?string $model = Review::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';

    protected static ?string $navigationGroup = 'Leads';

    protected static ?string $navigationLabel = 'Reviews';

    /** Badge = reviews awaiting moderation. */
    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', ReviewStatus::Pending->value)->count() ?: null;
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
                Tables\Columns\TextColumn::make('student.name')
                    ->label('Student')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tutorProfile.user.name')
                    ->label('Tutor')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rating')
                    ->formatStateUsing(fn (int $state) => str_repeat('★', $state)),
                Tables\Columns\TextColumn::make('comment')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (ReviewStatus $state) => $state->label())
                    ->color(fn (ReviewStatus $state) => $state->color()),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ReviewStatus::options())
                    ->default(ReviewStatus::Pending->value),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn (Review $record) => $record->status !== ReviewStatus::Approved)
                    ->requiresConfirmation()
                    ->action(fn (Review $record) => static::moderate($record, ReviewStatus::Approved)),
                Tables\Actions\Action::make('reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->visible(fn (Review $record) => $record->status !== ReviewStatus::Rejected)
                    ->requiresConfirmation()
                    ->action(fn (Review $record) => static::moderate($record, ReviewStatus::Rejected)),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListReviews::route('/'),
        ];
    }

    /**
     * Set the review status, audit it, and recompute the tutor's rating
     * (which only counts approved reviews).
     */
    protected static function moderate(Review $record, ReviewStatus $status): void
    {
        $record->update(['status' => $status]);

        AdminActivityLog::record(
            $status === ReviewStatus::Approved ? 'review.approved' : 'review.rejected',
            $record,
        );

        app(RatingService::class)->recompute($record->tutorProfile);

        Notification::make()
            ->title('Review '.$status->label())
            ->success()
            ->send();
    }
}
