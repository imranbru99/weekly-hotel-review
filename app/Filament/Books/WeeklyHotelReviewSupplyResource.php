<?php

namespace App\Filament\Books;

use App\Filament\Books\WeeklyHotelReviewSupplyResource\Pages;
use App\Models\WeeklyHotelReviewSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WeeklyHotelReviewSupplyResource extends Resource
{
    protected static ?string $model = WeeklyHotelReviewSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Weekly Hotel Review';

    protected static ?string $modelLabel = 'Suppliers · Weekly Hotel Review';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('supplier_name')->label('Supplier')->required()->maxLength(180),
                Forms\Components\TextInput::make('last_cost')->label('Last cost')->numeric(),
                Forms\Components\TextInput::make('lead_days')->label('Lead days')->numeric(),
                Forms\Components\Toggle::make('preferred')->label('Preferred'),
                Forms\Components\TextInput::make('min_order')->label('Minimum order')->numeric(),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier_name')->label('Supplier')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_cost')->label('Last cost')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lead_days')->label('Lead days')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('preferred')->label('Preferred')->boolean(),
                Tables\Columns\TextColumn::make('min_order')->label('Minimum order')->searchable()->sortable(),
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
