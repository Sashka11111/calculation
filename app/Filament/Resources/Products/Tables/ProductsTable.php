<?php

namespace App\Filament\Resources\Products\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Назва продукції')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('К-сть (шт)'),

                TextColumn::make('esv')
                    ->label('ЄСВ (22%)')
                    ->money('UAH')
                    ->description('від з/п'),

                TextColumn::make('preparation_costs')
                    ->label('Підготовка (200%)')
                    ->money('UAH'),

                TextColumn::make('admin_costs')
                    ->label('Адмін. витрати (120%)')
                    ->money('UAH'),

                TextColumn::make('unit_cost')
                    ->label('Собівартість/од')
                    ->weight('bold')
                    ->color('primary')
                    ->money('UAH'),

                TextColumn::make('total_cost')
                    ->label('Загальний випуск')
                    ->weight('bold')
                    ->color('success')
                    ->money('UAH'),
            ])
            ->filters([
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()->label('Експорт розрахунків')
                ]),
            ]);
    }
}
