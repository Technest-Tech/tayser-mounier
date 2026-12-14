<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationGroup(): ?string
    {
        return __('admin.group_content');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.articles');
    }

    public static function getModelLabel(): string
    {
        return __('admin.article');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.articles');
    }

    public static function form(Form $form): Form
    {
        return $form
            ->columns(3)
            ->schema([
                Forms\Components\Section::make(__('admin.article_details'))
                    ->columnSpan(2)
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label(__('admin.title'))
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Textarea::make('excerpt')
                            ->label(__('admin.excerpt'))
                            ->helperText(__('admin.excerpt_hint'))
                            ->rows(2)
                            ->maxLength(500),

                        Forms\Components\RichEditor::make('body')
                            ->label(__('admin.content'))
                            ->required()
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('article-images')
                            ->toolbarButtons([
                                'h2', 'h3', 'bold', 'italic', 'underline', 'strike',
                                'bulletList', 'orderedList', 'blockquote', 'link',
                                'attachFiles', 'undo', 'redo',
                            ]),
                    ]),

                Forms\Components\Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Forms\Components\Section::make(__('admin.publishing'))
                            ->schema([
                                Forms\Components\Toggle::make('is_published')
                                    ->label(__('admin.is_published'))
                                    ->default(false),

                                Forms\Components\DateTimePicker::make('published_at')
                                    ->label(__('admin.published_at'))
                                    ->helperText(__('admin.published_at_hint'))
                                    ->timezone(config('localization.display_timezone'))
                                    ->native(false)
                                    ->seconds(false),

                                Forms\Components\TextInput::make('slug')
                                    ->label(__('admin.slug'))
                                    ->helperText(__('admin.slug_hint'))
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                            ]),

                        Forms\Components\Section::make(__('admin.cover'))
                            ->schema([
                                Forms\Components\FileUpload::make('cover')
                                    ->hiddenLabel()
                                    ->image()
                                    ->disk('public')
                                    ->directory('article-covers')
                                    ->imageEditor()
                                    ->maxSize(5120),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover')
                    ->label('')
                    ->disk('public')
                    ->width(96)
                    ->height(54),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('admin.title'))
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label(__('admin.is_published'))
                    ->boolean(),

                Tables\Columns\TextColumn::make('published_at')
                    ->label(__('admin.published_at'))
                    ->dateTime('Y-m-d H:i', config('localization.display_timezone'))
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label(__('admin.is_published')),
            ])
            ->actions([
                Tables\Actions\Action::make('view')
                    ->label(__('admin.view_on_site'))
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->color('gray')
                    ->url(fn (Article $record) => route('articles.show', $record))
                    ->openUrlInNewTab(),
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
