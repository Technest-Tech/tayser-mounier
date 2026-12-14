<?php

namespace App\Filament\Resources;

use App\Enums\AnnouncementMedia;
use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use App\Support\YouTube;
use Closure;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * "الواجهة الرئيسية": what visitors see first on the homepage.
 */
class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): ?string
    {
        return __('admin.group_content');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.announcements');
    }

    public static function getModelLabel(): string
    {
        return __('admin.announcement');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.announcements');
    }

    public static function form(Form $form): Form
    {
        $media = fn (Forms\Get $get): ?AnnouncementMedia => AnnouncementMedia::tryFrom((string) $get('media_type'));

        return $form->schema([
            Forms\Components\Section::make(__('admin.media'))
                ->schema([
                    Forms\Components\ToggleButtons::make('media_type')
                        ->label(__('admin.media_type'))
                        ->options(collect(AnnouncementMedia::cases())->mapWithKeys(fn ($c) => [$c->value => $c->label()]))
                        ->icons([
                            AnnouncementMedia::None->value => 'heroicon-o-bars-3-bottom-right',
                            AnnouncementMedia::Image->value => 'heroicon-o-photo',
                            AnnouncementMedia::Video->value => 'heroicon-o-film',
                            AnnouncementMedia::Youtube->value => 'heroicon-o-play-circle',
                        ])
                        ->inline()
                        ->default(AnnouncementMedia::Image->value)
                        ->required()
                        ->live(),

                    Forms\Components\FileUpload::make('image')
                        ->label(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Video ? __('admin.poster_image') : __('admin.image'))
                        ->image()
                        ->disk('public')
                        ->directory('announcements')
                        ->imageEditor()
                        ->maxSize(5120)
                        ->visible(fn (Forms\Get $get) => in_array($media($get), [AnnouncementMedia::Image, AnnouncementMedia::Video], true))
                        ->required(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Image),

                    Forms\Components\FileUpload::make('video')
                        ->label(__('admin.video_file'))
                        ->helperText(__('admin.video_file_hint'))
                        ->disk('public')
                        ->directory('announcements')
                        ->acceptedFileTypes(['video/mp4', 'video/webm'])
                        ->maxSize(102400)
                        ->visible(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Video)
                        ->required(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Video),

                    Forms\Components\TextInput::make('youtube_id')
                        ->label(__('admin.youtube_url'))
                        ->helperText(__('admin.youtube_url_hint'))
                        ->placeholder('https://www.youtube.com/watch?v=…')
                        ->formatStateUsing(fn (?string $state) => $state ? "https://youtu.be/{$state}" : null)
                        ->rules([
                            fn () => function (string $attribute, $value, Closure $fail) {
                                if (filled($value) && ! YouTube::id($value)) {
                                    $fail(__('admin.youtube_url_invalid'));
                                }
                            },
                        ])
                        ->visible(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Youtube)
                        ->required(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::Youtube),
                ]),

            Forms\Components\Section::make(__('admin.announcement_content'))
                ->description(__('admin.announcement_content_hint'))
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('badge')
                        ->label(__('admin.badge'))
                        ->helperText(__('admin.badge_hint'))
                        ->placeholder(__('admin.badge_placeholder'))
                        ->maxLength(60),

                    Forms\Components\TextInput::make('title')
                        ->label(__('admin.title'))
                        ->maxLength(255)
                        ->required(fn (Forms\Get $get) => $media($get) === AnnouncementMedia::None)
                        ->validationMessages(['required' => __('admin.title_required_without_media')]),

                    Forms\Components\Textarea::make('body')
                        ->label(__('admin.body'))
                        ->rows(3)
                        ->maxLength(1000)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('button_text')
                        ->label(__('admin.button_text'))
                        ->maxLength(60)
                        ->requiredWith('button_url'),

                    Forms\Components\TextInput::make('button_url')
                        ->label(__('admin.button_url'))
                        ->helperText(__('admin.button_url_hint'))
                        ->placeholder('/books')
                        ->maxLength(500)
                        ->rules([
                            fn () => function (string $attribute, $value, Closure $fail) {
                                if (filled($value) && ! preg_match('~^(/|https?://)~i', $value)) {
                                    $fail(__('admin.button_url_invalid'));
                                }
                            },
                        ]),
                ]),

            Forms\Components\Section::make(__('admin.publishing'))
                ->schema([
                    Forms\Components\Toggle::make('is_active')
                        ->label(__('admin.is_active'))
                        ->default(true),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->disk('public')
                    ->width(96)
                    ->height(54),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('admin.title'))
                    ->description(fn (Announcement $record) => $record->badge)
                    ->placeholder('—')
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('media_type')
                    ->label(__('admin.media_type'))
                    ->badge()
                    ->formatStateUsing(fn (AnnouncementMedia $state) => $state->label()),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('admin.is_active')),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label(__('admin.updated_at'))
                    ->since()
                    ->sortable()
                    ->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}
