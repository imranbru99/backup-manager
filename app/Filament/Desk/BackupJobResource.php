<?php

namespace App\Filament\Desk;

use App\Filament\Desk\BackupJobResource\Pages;
use App\Models\BackupJob;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BackupJobResource extends Resource
{
    protected static ?string $model = BackupJob::class;

    protected static ?string $navigationIcon = 'heroicon-o-archive-box';

    protected static ?string $navigationLabel = 'Backups';

    protected static ?string $modelLabel = 'Backup Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('job')->label('Job')->required()->maxLength(180),
                Forms\Components\TextInput::make('target')->label('Target')->required()->maxLength(180),
                Forms\Components\Toggle::make('ok')->label('Succeeded'),
                Forms\Components\DatePicker::make('ran_on')->label('Ran'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('job')->label('Job')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('target')->label('Target')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ok')->label('Succeeded')->boolean(),
                Tables\Columns\TextColumn::make('ran_on')->label('Ran')->date()->sortable(),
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
