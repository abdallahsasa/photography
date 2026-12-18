<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ServicePackageResource\Pages;
use App\Filament\Resources\ServicePackageResource\RelationManagers;
use App\Models\ServicePackage;
use App\Services\CurrencyService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Resources\Concerns\Translatable;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ServicePackageResource extends Resource
{
    use Translatable;

    protected static ?string $model = ServicePackage::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('service_id')
                    ->relationship('service', 'title')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('title')
                    ->required(),
                Forms\Components\TextInput::make('note')
                    ->label('Note / Subtitle')
                    ->hint('A short highlighted note under the package title')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('price')
                    ->label('Price (New SYP)')
                    ->numeric()
                    ->minValue(0)
                    ->step('0.01')
                    ->helperText('Enter the price in New Syrian Pounds. It is stored internally in Old SYP automatically.')
                    ->formatStateUsing(fn ($state) => app(CurrencyService::class)->oldToNewInput($state))
                    ->dehydrateStateUsing(fn ($state) => app(CurrencyService::class)->newToOld($state))
                    ->required(),
                Forms\Components\TextInput::make('duration')
                    ->placeholder('e.g. 1 Hour, 3 Corners')
                    ->maxLength(255),
                Forms\Components\TextInput::make('edited_photos_count')
                    ->numeric()
                    ->placeholder('Number of edited photos'),
                Forms\Components\TextInput::make('delivery_time')
                    ->placeholder('e.g. 4-5 Days, 1 Week')
                    ->maxLength(255),
                Forms\Components\TagsInput::make('features')
                    ->placeholder('Add a feature and press Enter')
                    ->columnSpanFull(),
                Forms\Components\Select::make('addons')
                    ->label('Optional Add-ons')
                    ->relationship('addons', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->helperText('Assign structured optional add-ons that visitors can select in the WhatsApp booking sheet.')
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_featured')
                    ->required(),
                Forms\Components\TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('service.title')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Price (New SYP)')
                    ->formatStateUsing(fn ($state) => app(CurrencyService::class)->formatFromOld($state, CurrencyService::SYP_NEW))
                    ->placeholder('—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('edited_photos_count')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListServicePackages::route('/'),
            'create' => Pages\CreateServicePackage::route('/create'),
            'edit' => Pages\EditServicePackage::route('/{record}/edit'),
        ];
    }
}
