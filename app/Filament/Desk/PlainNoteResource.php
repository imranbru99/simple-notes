<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PlainNoteResource\Pages;
use App\Models\PlainNote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlainNoteResource extends Resource
{
    protected static ?string $model = PlainNote::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Notes';

    protected static ?string $modelLabel = 'Simple Notes';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\Textarea::make('body')->label('Body')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('pinned')->label('Pinned'),
                Forms\Components\DatePicker::make('written_on')->label('Written'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('body')->label('Body')->limit(40)->toggleable(),
                Tables\Columns\IconColumn::make('pinned')->label('Pinned')->boolean(),
                Tables\Columns\TextColumn::make('written_on')->label('Written')->date()->sortable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
