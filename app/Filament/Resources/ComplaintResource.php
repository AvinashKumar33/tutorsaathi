<?php

namespace App\Filament\Resources;

use App\Enums\ComplaintStatus;
use App\Filament\Resources\ComplaintResource\Pages;
use App\Models\AdminActivityLog;
use App\Models\Complaint;
use Filament\Forms;
use Filament\Infolists\Components as Info;
use Filament\Infolists\Infolist;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationGroup = 'Support';

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', ComplaintStatus::Open->value)->count() ?: null;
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
                Tables\Columns\TextColumn::make('subject')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('user.name')->label('By')->searchable(),
                Tables\Columns\TextColumn::make('tutorProfile.user.name')->label('About tutor')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (ComplaintStatus $state) => $state->label())
                    ->color(fn (ComplaintStatus $state) => $state->color()),
                Tables\Columns\TextColumn::make('created_at')->label('Filed')->dateTime('d M Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(ComplaintStatus::options())
                    ->default(ComplaintStatus::Open->value),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('moderate')
                    ->label('Update')
                    ->icon('heroicon-o-pencil-square')
                    ->form([
                        Forms\Components\Select::make('status')
                            ->options(ComplaintStatus::options())
                            ->required(),
                        Forms\Components\Textarea::make('admin_note')
                            ->label('Response to the user')
                            ->maxLength(2000),
                    ])
                    ->fillForm(fn (Complaint $record) => [
                        'status' => $record->status->value,
                        'admin_note' => $record->admin_note,
                    ])
                    ->action(fn (Complaint $record, array $data) => static::moderate($record, $data)),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Info\Section::make('Complaint')
                ->columns(2)
                ->schema([
                    Info\TextEntry::make('subject')->columnSpanFull(),
                    Info\TextEntry::make('user.name')->label('Raised by'),
                    Info\TextEntry::make('tutorProfile.user.name')->label('About tutor')->placeholder('—'),
                    Info\TextEntry::make('status')
                        ->badge()
                        ->formatStateUsing(fn (ComplaintStatus $state) => $state->label())
                        ->color(fn (ComplaintStatus $state) => $state->color()),
                    Info\TextEntry::make('created_at')->dateTime(),
                    Info\TextEntry::make('message')->columnSpanFull(),
                    Info\TextEntry::make('admin_note')->label('Admin response')->placeholder('—')->columnSpanFull(),
                ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComplaints::route('/'),
            'view' => Pages\ViewComplaint::route('/{record}'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected static function moderate(Complaint $record, array $data): void
    {
        $status = ComplaintStatus::from($data['status']);

        $record->update([
            'status' => $status,
            'admin_note' => $data['admin_note'] ?? null,
            'resolved_at' => in_array($status, [ComplaintStatus::Resolved, ComplaintStatus::Dismissed], true) ? now() : null,
        ]);

        AdminActivityLog::record('complaint.updated', $record, ['status' => $status->value]);

        Notification::make()->title('Complaint updated')->success()->send();
    }
}
