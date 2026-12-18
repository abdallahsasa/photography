<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PackageAddonResource\Pages;
use App\Models\PackageAddon;
use App\Services\CurrencyService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PackageAddonResource extends Resource
{
    use Translatable;

    protected static ?string $model = PackageAddon::class;

    protected static ?string $navigationIcon = 'heroicon-o-plus-circle';

    protected static ?string $navigationLabel = 'Package Add-ons';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('description')
                    ->maxLength(500)
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->label('Price (New SYP)')
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01')
                    ->helperText('Enter the add-on price in New Syrian Pounds. Stored internally in Old SYP automatically.')
                    ->formatStateUsing(fn ($state) => app(CurrencyService::class)->oldToNewInput($state))
                    ->dehydrateStateUsing(fn ($state) => app(CurrencyService::class)->newToOld($state))
                    ->required(),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->required(),
                Forms\Components\Toggle::make('supports_quantity')
                    ->label('Allow Quantity Selection')
                    ->helperText('Enable for per-item add-ons like additional edited photos.')
                    ->default(false)
                    ->live(),
                Forms\Components\TextInput::make('max_quantity')
                    ->label('Maximum Quantity')
                    ->numeric()
                    ->minValue(1)
                    ->maxValue(100)
                    ->default(10)
                    ->visible(fn (Get $get): bool => (bool) $get('supports_quantity')),
                Forms\Components\Toggle::make('is_active')
                    ->default(true)
                    ->required(),
                Forms\Components\Select::make('packages')
                    ->label('Assigned Packages')
                    ->relationship('packages', 'title')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Price (New SYP)')
                    ->formatStateUsing(fn ($state) => app(CurrencyService::class)->formatFromOld($state, CurrencyService::SYP_NEW))
                    ->sortable(),
                Tables\Columns\IconColumn::make('supports_quantity')
                    ->label('Qty')
                    ->boolean(),
                Tables\Columns\TextColumn::make('packages_count')
                    ->counts('packages')
                    ->label('Packages'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->sortable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
            ])
            ->defaultSort('sort_order')
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPackageAddons::route('/'),
            'create' => Pages\CreatePackageAddon::route('/create'),
            'edit' => Pages\EditPackageAddon::route('/{record}/edit'),
        ];
    }
}
