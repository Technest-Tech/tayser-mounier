<?php

namespace App\Filament\Resources;

use App\Enums\CourseRequestStatus;
use App\Filament\Resources\CourseRequestResource\Pages;
use App\Models\CourseRequest;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Collection;

/**
 * Booking requests sent from the public "احجز دورتك" page.
 */
class CourseRequestResource extends Resource
{
    protected static ?string $model = CourseRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.group_booking');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.course_requests');
    }

    public static function getModelLabel(): string
    {
        return __('admin.course_request');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.course_requests');
    }

    /** Unhandled requests, shown as a badge in the sidebar. */
    public static function getNavigationBadge(): ?string
    {
        $new = CourseRequest::where('status', CourseRequestStatus::New)->count();

        return $new > 0 ? (string) $new : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(3)
            ->schema([
                Forms\Components\Section::make(__('admin.request_details'))
                    ->columnSpan(2)
                    ->columns(2)
                    ->schema([
                        Forms\Components\Placeholder::make('program')
                            ->label(__('admin.requested_program'))
                            ->content(fn (?CourseRequest $record) => $record?->program_title ?: __('admin.not_specified')),
                        Forms\Components\Placeholder::make('received')
                            ->label(__('admin.received_at'))
                            ->content(fn (?CourseRequest $record) => $record?->created_at?->timezone(config('localization.display_timezone'))->format('Y-m-d H:i')),
                        Forms\Components\Placeholder::make('organization_view')
                            ->label(__('admin.organization'))
                            ->content(fn (?CourseRequest $record) => $record?->organization),
                        Forms\Components\Placeholder::make('contact_view')
                            ->label(__('admin.contact_name'))
                            ->content(fn (?CourseRequest $record) => $record?->contact_name),
                        Forms\Components\Placeholder::make('phone_view')
                            ->label(__('admin.phone'))
                            ->content(fn (?CourseRequest $record) => $record?->phone),
                        Forms\Components\Placeholder::make('email_view')
                            ->label(__('admin.email'))
                            ->content(fn (?CourseRequest $record) => $record?->email ?: '—'),
                        Forms\Components\Placeholder::make('attendees_view')
                            ->label(__('admin.attendees'))
                            ->content(fn (?CourseRequest $record) => $record?->attendees ?: '—'),
                        Forms\Components\Placeholder::make('message_view')
                            ->label(__('admin.message'))
                            ->content(fn (?CourseRequest $record) => $record?->message ?: '—')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make(__('admin.follow_up'))
                    ->columnSpan(1)
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label(__('admin.status'))
                            ->options(collect(CourseRequestStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                            ->required()
                            ->native(false),
                        Forms\Components\Textarea::make('admin_notes')
                            ->label(__('admin.admin_notes'))
                            ->helperText(__('admin.admin_notes_hint'))
                            ->rows(6),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('organization')
                    ->label(__('admin.organization'))
                    ->description(fn (CourseRequest $record) => $record->contact_name)
                    ->searchable(['organization', 'contact_name'])
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('program_title')
                    ->label(__('admin.requested_program'))
                    ->placeholder(__('admin.not_specified'))
                    ->wrap(),

                Tables\Columns\TextColumn::make('phone')
                    ->label(__('admin.phone'))
                    ->searchable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('status')
                    ->label(__('admin.status'))
                    ->badge()
                    ->formatStateUsing(fn (CourseRequestStatus $state) => $state->label())
                    ->color(fn (CourseRequestStatus $state) => $state->color()),

                Tables\Columns\TextColumn::make('created_at')
                    ->label(__('admin.received_at'))
                    ->since()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label(__('admin.status'))
                    ->options(collect(CourseRequestStatus::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()])),
                Tables\Filters\SelectFilter::make('training_program_id')
                    ->label(__('admin.requested_program'))
                    ->relationship('program', 'title'),
            ])
            ->actions([
                Tables\Actions\Action::make('whatsapp')
                    ->label(__('admin.contact_whatsapp'))
                    ->icon('heroicon-o-chat-bubble-left-right')
                    ->color('success')
                    ->url(fn (CourseRequest $record) => 'https://wa.me/'.$record->whatsappNumber())
                    ->openUrlInNewTab()
                    ->visible(fn (CourseRequest $record) => $record->whatsappNumber() !== ''),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('markContacted')
                        ->label(__('admin.mark_contacted'))
                        ->icon('heroicon-o-check')
                        ->action(fn (Collection $records) => $records->each->update(['status' => CourseRequestStatus::Contacted]))
                        ->deselectRecordsAfterCompletion(),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourseRequests::route('/'),
            'edit' => Pages\EditCourseRequest::route('/{record}/edit'),
        ];
    }
}
