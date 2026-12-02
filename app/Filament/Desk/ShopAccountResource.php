<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ShopAccountResource\Pages;
use App\Models\ShopAccount;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShopAccountResource extends Resource
{
    protected static ?string $model = ShopAccount::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationLabel = 'Shop CRM';

    protected static ?string $modelLabel = 'CRM for Small Business';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('shop')->label('Shop')->required()->maxLength(180),
                Forms\Components\TextInput::make('owner')->label('Owner')->required()->maxLength(180),
                Forms\Components\TextInput::make('usual_order')->label('Usual order')->required()->maxLength(180),
                Forms\Components\DatePicker::make('last_on')->label('Last order'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('shop')->label('Shop')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('owner')->label('Owner')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('usual_order')->label('Usual order')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_on')->label('Last order')->date()->sortable(),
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
