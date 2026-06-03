<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CaseStudyResource\Pages;
use App\Models\CaseStudy;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CaseStudyResource extends Resource
{
    protected static ?string $model = CaseStudy::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Кейсы';
    protected static ?string $modelLabel = 'Кейс';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('title')->required(),
            Forms\Components\TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Forms\Components\Textarea::make('excerpt'),
            Forms\Components\RichEditor::make('content'),
            Forms\Components\TextInput::make('client_name'),
            Forms\Components\TextInput::make('result_metric')->label('Результат'),
            Forms\Components\Toggle::make('members_only')->label('Только для авторизованных')->default(true),
            Forms\Components\Toggle::make('is_published')->default(true),
            Forms\Components\DateTimePicker::make('published_at'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('title'),
            Tables\Columns\TextColumn::make('result_metric'),
            Tables\Columns\IconColumn::make('members_only')->boolean(),
        ])->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageCaseStudies::route('/')];
    }
}
