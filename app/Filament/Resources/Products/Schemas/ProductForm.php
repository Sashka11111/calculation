<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->schema([

            Section::make('Основна інформація')
                ->icon('heroicon-o-cube')
                ->compact()
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('name')
                            ->label('Назва продукції')
                            ->placeholder('Наприклад: Стіл обідній')
                            ->prefixIcon('heroicon-o-tag')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('quantity')
                            ->label('Кількість (шт)')
                            ->prefixIcon('heroicon-o-hashtag')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1)
                            ->suffix('шт'),
                    ]),
                ]),

            Section::make('Матеріальні витрати')
                ->icon('heroicon-o-archive-box')
                ->compact()
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('raw_materials')
                            ->label('Сировина та основні матеріали')
                            ->prefixIcon('heroicon-o-beaker')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),

                        TextInput::make('auxiliary_materials')
                            ->label('Допоміжні матеріали')
                            ->prefixIcon('heroicon-o-wrench-screwdriver')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),

                    ]),
                ]),

            Section::make('Оплата праці')
                ->icon('heroicon-o-users')
                ->compact()
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('basic_salary')
                            ->label('Основна з/п')
                            ->helperText('База для ЄСВ (22%), підготовки (200%), адмін (120%)')
                            ->prefixIcon('heroicon-o-banknotes')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),

                        TextInput::make('additional_salary')
                            ->label('Додаткова з/п')
                            ->helperText('Премії, надбавки, доплати')
                            ->prefixIcon('heroicon-o-plus-circle')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),
                    ]),
                ]),

            Section::make('Накладні витрати')
                ->icon('heroicon-o-building-office')
                ->compact()
                ->schema([
                    Grid::make(2)->schema([
                        TextInput::make('general_production_costs')
                            ->label('Загальновиробничі витрати')
                            ->helperText('Амортизація, оренда цеху, електроенергія тощо')
                            ->prefixIcon('heroicon-o-cog-6-tooth')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),

                        TextInput::make('returnable_waste')
                            ->label('Зворотні відходи (-)')
                            ->prefixIcon('heroicon-o-arrow-uturn-left')
                            ->numeric()->default(0)->required()
                            ->suffix('грн')->minValue(0),
                    ]),
                ]),

        ]);
    }
}
