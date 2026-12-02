<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PdfJobResource\Pages;
use App\Models\PdfJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PdfJobResource extends Resource
{
    protected static ?string $model = PdfJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-document';

    protected static ?string $navigationLabel = 'PDFs';

    protected static ?string $modelLabel = 'PDF Tools Personal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Select::make('job')->label('Job')->options(['merge' => 'Merge', 'split' => 'Split', 'compress' => 'Compress'])->required(),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
                Forms\Components\TextInput::make('output')->label('Output')->required()->maxLength(180),
                Forms\Components\TextInput::make('pages')->label('Pages')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job')->label('Job')->badge()->searchable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('output')->label('Output')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pages')->label('Pages')->searchable()->sortable(),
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
