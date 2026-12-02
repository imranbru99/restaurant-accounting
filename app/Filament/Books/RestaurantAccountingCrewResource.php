<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantAccountingCrewResource\Pages;
use App\Models\RestaurantAccountingCrew;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantAccountingCrewResource extends Resource
{
    protected static ?string $model = RestaurantAccountingCrew::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Crew · Karachi';

    protected static ?string $modelLabel = 'Crew · Karachi';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('crew_name')->label('Person')->required()->maxLength(180),
                Forms\Components\TextInput::make('hourly_rate')->label('Hourly rate')->numeric(),
                Forms\Components\DatePicker::make('hired_on')->label('Hired'),
                Forms\Components\Toggle::make('overtime_ok')->label('Overtime ok'),
                Forms\Components\TextInput::make('badge_code')->label('Badge')->required()->maxLength(180),
                Forms\Components\Textarea::make('crew_note')->label('Crew note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('crew_name')->label('Person')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hourly_rate')->label('Hourly rate')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hired_on')->label('Hired')->date()->sortable(),
                Tables\Columns\IconColumn::make('overtime_ok')->label('Overtime ok')->boolean(),
                Tables\Columns\TextColumn::make('badge_code')->label('Badge')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('crew_note')->label('Crew note')->limit(40)->toggleable(),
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
