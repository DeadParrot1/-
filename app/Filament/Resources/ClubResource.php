<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClubResource\Pages;
use App\Models\Club;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClubResource extends Resource
{
    protected static ?string $model = Club::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Клубы';

    protected static ?string $modelLabel = 'Клуб';

    protected static ?string $pluralModelLabel = 'Клубы';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('name')->label('Название')->required(),
            Forms\Components\TextInput::make('slug')->label('Slug')->required()->unique(ignoreRecord: true),
            Forms\Components\TextInput::make('city')->label('Город')->required(),
            Forms\Components\TextInput::make('address')->label('Адрес')->required(),
            Forms\Components\TextInput::make('phone')->label('Телефон')->tel(),
            Forms\Components\TextInput::make('email')->label('Email')->email(),
            Forms\Components\Textarea::make('description')->label('Описание')->rows(4),
            Forms\Components\TextInput::make('working_hours')->label('Часы работы'),
            Forms\Components\TextInput::make('area_sqm')->label('Площадь (м²')->numeric(),
            Forms\Components\Toggle::make('is_active')->label('Активен')->default(true),
            Forms\Components\TextInput::make('sort_order')->label('Порядок')->numeric()->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('city')->label('Город'),
                Tables\Columns\IconColumn::make('is_active')->label('Активен')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListClubs::route('/'),
            'create' => Pages\CreateClub::route('/create'),
            'edit' => Pages\EditClub::route('/{record}/edit'),
        ];
    }
}
