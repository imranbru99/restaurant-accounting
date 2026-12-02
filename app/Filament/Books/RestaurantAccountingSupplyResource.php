<?php

namespace App\Filament\Books;

use App\Filament\Books\RestaurantAccountingSupplyResource\Pages;
use App\Models\RestaurantAccountingSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RestaurantAccountingSupplyResource extends Resource
{
    protected static ?string $model = RestaurantAccountingSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Restaurant Accounting';

    protected static ?string $modelLabel = 'Suppliers · Restaurant Accounting';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('pack_qty')->label('Pack quantity')->numeric(),
                Forms\Components\Toggle::make('preferred')->label('Preferred'),
                Forms\Components\DatePicker::make('contract_until')->label('Contract until'),
                Forms\Components\Toggle::make('quality_ok')->label('Quality ok'),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pack_qty')->label('Pack quantity')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('preferred')->label('Preferred')->boolean(),
                Tables\Columns\TextColumn::make('contract_until')->label('Contract until')->date()->sortable(),
                Tables\Columns\IconColumn::make('quality_ok')->label('Quality ok')->boolean(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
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
