<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TrainingProgramResource\Pages;
use App\Models\TrainingProgram;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

/**
 * "احجز دورتك": the courses organizations can ask to have delivered.
 */
class TrainingProgramResource extends Resource
{
    protected static ?string $model = TrainingProgram::class;

    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'title';

    public static function getNavigationGroup(): ?string
    {
        return __('admin.group_booking');
    }

    public static function getNavigationLabel(): string
    {
        return __('admin.training_programs');
    }

    public static function getModelLabel(): string
    {
        return __('admin.training_program');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.training_programs');
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(__('admin.training_program'))
                ->description(__('admin.training_program_hint'))
                ->columns(2)
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label(__('admin.title'))
                        ->required()
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('summary')
                        ->label(__('admin.summary'))
                        ->rows(3)
                        ->maxLength(1000)
                        ->columnSpanFull(),

                    Forms\Components\TextInput::make('duration')
                        ->label(__('admin.duration'))
                        ->placeholder(__('admin.duration_placeholder'))
                        ->maxLength(255),

                    Forms\Components\TextInput::make('audience')
                        ->label(__('admin.audience'))
                        ->placeholder(__('admin.audience_placeholder'))
                        ->maxLength(255),

                    Forms\Components\FileUpload::make('image')
                        ->label(__('admin.image'))
                        ->image()
                        ->disk('public')
                        ->directory('training-programs')
                        ->imageEditor()
                        ->maxSize(5120),

                    Forms\Components\Toggle::make('is_active')
                        ->label(__('admin.is_active'))
                        ->default(true)
                        ->inline(false),
                ]),

            Forms\Components\Section::make(__('admin.topics'))
                ->schema([
                    Forms\Components\Repeater::make('topics')
                        ->hiddenLabel()
                        ->simple(
                            Forms\Components\TextInput::make('topic')
                                ->label(__('admin.topic'))
                                ->required()
                                ->maxLength(500),
                        )
                        ->addActionLabel(__('admin.add_topic'))
                        ->reorderable()
                        ->defaultItems(1),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->modifyQueryUsing(fn ($query) => $query->withCount('requests'))
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('title')
                    ->label(__('admin.title'))
                    ->description(fn (TrainingProgram $record) => $record->duration)
                    ->searchable()
                    ->weight('bold')
                    ->wrap(),

                Tables\Columns\TextColumn::make('topics_count')
                    ->label(__('admin.topics_count'))
                    ->state(fn (TrainingProgram $record) => count($record->topicList()))
                    ->badge()
                    ->color('gray'),

                Tables\Columns\TextColumn::make('requests_count')
                    ->label(__('admin.requests_count'))
                    ->badge(),

                Tables\Columns\ToggleColumn::make('is_active')
                    ->label(__('admin.is_active')),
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
            'index' => Pages\ListTrainingPrograms::route('/'),
            'create' => Pages\CreateTrainingProgram::route('/create'),
            'edit' => Pages\EditTrainingProgram::route('/{record}/edit'),
        ];
    }
}
