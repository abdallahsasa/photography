<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WebsiteSettingResource\Pages;
use App\Filament\Resources\WebsiteSettingResource\RelationManagers;
use App\Models\WebsiteSetting;
use App\Services\CurrencyService;
use App\Services\ExchangeRateService;
use Filament\Forms;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Concerns\Translatable;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\HtmlString;

class WebsiteSettingResource extends Resource
{
    use Translatable;

    protected static ?string $model = WebsiteSetting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('General Information')
                    ->schema([
                        Forms\Components\TextInput::make('site_name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('email')
                            ->email()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('phone')
                            ->tel()
                            ->maxLength(50),
                        Forms\Components\TextInput::make('whatsapp_number')
                            ->maxLength(50),
                        Forms\Components\Textarea::make('address')
                            ->maxLength(500),
                        Forms\Components\Toggle::make('is_coming_soon')
                            ->label('Enable Coming Soon Mode')
                            ->helperText('When enabled, regular visitors will see a Coming Soon page.')
                            ->default(false),
                    ])->columnSpan(2),

                Forms\Components\Group::make()
                    ->schema([
                        Forms\Components\Section::make('Logo & Photographer Portrait')
                            ->schema([
                                Forms\Components\SpatieMediaLibraryFileUpload::make('logo')
                                    ->collection('logo')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->maxSize(5120),
                                Forms\Components\SpatieMediaLibraryFileUpload::make('portrait')
                                    ->label('Photographer Portrait (About Page)')
                                    ->helperText('Optional portrait shown on the About page and homepage intro.')
                                    ->collection('portrait')
                                    ->image()
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp', 'image/gif'])
                                    ->maxSize(10240),
                            ]),
                        Forms\Components\Section::make('Social Links')
                            ->schema([
                                Forms\Components\TextInput::make('facebook_link')
                                    ->url()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('instagram_link')
                                    ->url()
                                    ->maxLength(255),
                                Forms\Components\TextInput::make('tiktok_link')
                                    ->url()
                                    ->maxLength(255),
                            ]),
                    ])->columnSpan(1),

                Forms\Components\Section::make(__('messages.exchange_rate_settings'))
                    ->description(__('messages.exchange_rate_settings_desc'))
                    ->headerActions([
                        FormAction::make('refreshExchangeRate')
                            ->label(__('messages.exchange_rate_refresh_now'))
                            ->icon('heroicon-o-arrow-path')
                            ->color('warning')
                            ->visible(fn (?WebsiteSetting $record): bool => $record !== null)
                            ->action(function (?WebsiteSetting $record, Get $get, $livewire): void {
                                if (! $record) {
                                    return;
                                }

                                $service = app(ExchangeRateService::class);
                                $result = $service->refreshForAdmin(
                                    setting: $record,
                                    source: $get('exchange_rate_source') ?: $record->exchange_rate_source,
                                    type: $get('exchange_rate_type') ?: $record->exchange_rate_type,
                                );

                                if ($result['status'] === 'updated') {
                                    Notification::make()
                                        ->title(__('messages.exchange_rate_refresh_success'))
                                        ->body($record->fresh()->exchange_rate_mode === ExchangeRateService::MODE_MANUAL
                                            ? __('messages.exchange_rate_manual_preserved_notice')
                                            : __('messages.exchange_rate_effective_updated', ['rate' => app(CurrencyService::class)->formatNumber((string) $result['rate'], 2)]))
                                        ->success()
                                        ->send();
                                } elseif (in_array($result['status'], ['cooldown', 'locked'], true)) {
                                    Notification::make()
                                        ->title($result['message'])
                                        ->warning()
                                        ->send();
                                } else {
                                    Notification::make()
                                        ->title(__('messages.exchange_rate_fetch_failed'))
                                        ->body($result['message'])
                                        ->danger()
                                        ->send();
                                }

                                if (method_exists($livewire, 'refreshFormData')) {
                                    $livewire->refreshFormData([
                                        'usd_exchange_rate',
                                        'usd_exchange_rate_updated_at',
                                        'auto_usd_exchange_rate',
                                        'exchange_rate_last_fetched_at',
                                        'exchange_rate_last_attempted_at',
                                        'exchange_rate_provider_timestamp',
                                        'exchange_rate_last_status',
                                        'exchange_rate_last_error',
                                    ]);
                                }
                            }),
                    ])
                    ->schema([
                        Forms\Components\Placeholder::make('stale_rate_warning')
                            ->hiddenLabel()
                            ->visible(fn (?WebsiteSetting $record): bool => app(ExchangeRateService::class)->isAutomaticDataStale($record))
                            ->content(fn (): HtmlString => new HtmlString(
                                '<div class="rounded-lg border border-amber-500/40 bg-amber-500/10 px-4 py-3 text-sm text-amber-300">'
                                . e(__('messages.exchange_rate_stale_warning'))
                                . '</div>'
                            ))
                            ->columnSpanFull(),

                        Forms\Components\Radio::make('exchange_rate_mode')
                            ->label(__('messages.exchange_rate_mode'))
                            ->options([
                                ExchangeRateService::MODE_AUTOMATIC => __('messages.exchange_rate_mode_automatic'),
                                ExchangeRateService::MODE_MANUAL => __('messages.exchange_rate_mode_manual'),
                            ])
                            ->default(ExchangeRateService::MODE_MANUAL)
                            ->inline()
                            ->inlineLabel(false)
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, ?WebsiteSetting $record): void {
                                if ($state === ExchangeRateService::MODE_MANUAL && blank($get('manual_usd_exchange_rate')) && $record?->manual_usd_exchange_rate) {
                                    $set('manual_usd_exchange_rate', (string) (float) $record->manual_usd_exchange_rate);
                                }
                            })
                            ->columnSpanFull(),

                        Forms\Components\Select::make('exchange_rate_source')
                            ->label(__('messages.exchange_rate_source'))
                            ->options([
                                ExchangeRateService::SOURCE_MARKET => __('messages.exchange_rate_source_market'),
                                ExchangeRateService::SOURCE_CBS => __('messages.exchange_rate_source_cbs'),
                            ])
                            ->default(ExchangeRateService::SOURCE_MARKET)
                            ->required(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC)
                            ->visible(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC),

                        Forms\Components\Select::make('exchange_rate_type')
                            ->label(__('messages.exchange_rate_type'))
                            ->options([
                                ExchangeRateService::TYPE_BUY => __('messages.exchange_rate_type_buy'),
                                ExchangeRateService::TYPE_SELL => __('messages.exchange_rate_type_sell'),
                                ExchangeRateService::TYPE_MID => __('messages.exchange_rate_type_mid'),
                            ])
                            ->default(ExchangeRateService::TYPE_MID)
                            ->required(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC)
                            ->visible(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC),

                        Forms\Components\Select::make('exchange_rate_update_frequency')
                            ->label(__('messages.exchange_rate_frequency'))
                            ->options([
                                30 => __('messages.exchange_rate_freq_30'),
                                60 => __('messages.exchange_rate_freq_60'),
                                360 => __('messages.exchange_rate_freq_360'),
                                720 => __('messages.exchange_rate_freq_720'),
                                1440 => __('messages.exchange_rate_freq_1440'),
                            ])
                            ->default(60)
                            ->required(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC)
                            ->visible(fn (Get $get): bool => $get('exchange_rate_mode') === ExchangeRateService::MODE_AUTOMATIC),

                        Forms\Components\TextInput::make('manual_usd_exchange_rate')
                            ->label(__('messages.exchange_rate_manual_input'))
                            ->numeric()
                            ->step('0.01')
                            ->nullable()
                            ->visible(fn (Get $get): bool => $get('exchange_rate_mode') !== ExchangeRateService::MODE_AUTOMATIC)
                            ->rule(static function (): \Closure {
                                return static function (string $attribute, mixed $value, \Closure $fail): void {
                                    if ($value !== null && $value !== '' && (! is_numeric($value) || (float) $value <= 0)) {
                                        $fail(__('messages.exchange_rate_must_be_positive'));
                                    }
                                };
                            })
                            ->placeholder('e.g. 158.25')
                            ->helperText(__('messages.exchange_rate_manual_helper'))
                            ->columnSpan(2),

                        Forms\Components\Fieldset::make(__('messages.exchange_rate_status_section'))
                            ->visible(fn (?WebsiteSetting $record): bool => $record !== null)
                            ->schema([
                                Forms\Components\Placeholder::make('status_effective_rate')
                                    ->label(__('messages.exchange_rate_effective'))
                                    ->content(fn (?WebsiteSetting $record): string => $record?->usd_exchange_rate
                                        ? app(CurrencyService::class)->formatNumber((string) $record->usd_exchange_rate, 2) . ' ' . __('messages.currency_unit_syp_new')
                                        : __('messages.exchange_rate_not_set')),

                                Forms\Components\Placeholder::make('status_mode')
                                    ->label(__('messages.exchange_rate_mode'))
                                    ->content(fn (?WebsiteSetting $record): string => $record?->exchange_rate_mode === ExchangeRateService::MODE_AUTOMATIC
                                        ? __('messages.exchange_rate_mode_automatic')
                                        : __('messages.exchange_rate_mode_manual')),

                                Forms\Components\Placeholder::make('status_source')
                                    ->label(__('messages.exchange_rate_source'))
                                    ->content(fn (?WebsiteSetting $record): string => self::formatSourceAndType($record)),

                                Forms\Components\Placeholder::make('status_auto_rate')
                                    ->label(__('messages.exchange_rate_last_auto'))
                                    ->content(fn (?WebsiteSetting $record): string => $record?->auto_usd_exchange_rate
                                        ? app(CurrencyService::class)->formatNumber((string) $record->auto_usd_exchange_rate, 2) . ' ' . __('messages.currency_unit_syp_new')
                                        : __('messages.exchange_rate_not_set')),

                                Forms\Components\Placeholder::make('status_last_success')
                                    ->label(__('messages.exchange_rate_last_success'))
                                    ->content(fn (?WebsiteSetting $record): string => self::formatLocalTimestamp($record?->exchange_rate_last_fetched_at)),

                                Forms\Components\Placeholder::make('status_last_attempt')
                                    ->label(__('messages.exchange_rate_last_attempt'))
                                    ->content(fn (?WebsiteSetting $record): string => self::formatLocalTimestamp($record?->exchange_rate_last_attempted_at)),

                                Forms\Components\Placeholder::make('status_provider_timestamp')
                                    ->label(__('messages.exchange_rate_provider_timestamp'))
                                    ->content(fn (?WebsiteSetting $record): string => self::formatLocalTimestamp($record?->exchange_rate_provider_timestamp)),

                                Forms\Components\Placeholder::make('status_next_update')
                                    ->label(__('messages.exchange_rate_next_update'))
                                    ->visible(fn (?WebsiteSetting $record): bool => $record?->exchange_rate_mode === ExchangeRateService::MODE_AUTOMATIC)
                                    ->content(fn (?WebsiteSetting $record): string => self::formatLocalTimestamp(app(ExchangeRateService::class)->getNextScheduledUpdate($record))),

                                Forms\Components\Placeholder::make('status_connection')
                                    ->label(__('messages.exchange_rate_connection_status'))
                                    ->content(fn (?WebsiteSetting $record): string => match ($record?->exchange_rate_last_status) {
                                        ExchangeRateService::STATUS_SUCCESS => __('messages.exchange_rate_status_connected'),
                                        ExchangeRateService::STATUS_RATE_LIMITED => __('messages.exchange_rate_status_rate_limited'),
                                        ExchangeRateService::STATUS_FAILED => __('messages.exchange_rate_status_failed'),
                                        default => __('messages.exchange_rate_status_unknown'),
                                    }),

                                Forms\Components\Placeholder::make('status_last_error')
                                    ->label(__('messages.exchange_rate_last_error'))
                                    ->visible(fn (?WebsiteSetting $record): bool => filled($record?->exchange_rate_last_error))
                                    ->content(fn (?WebsiteSetting $record): string => (string) $record?->exchange_rate_last_error)
                                    ->columnSpanFull(),
                            ])
                            ->columns(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                Forms\Components\Section::make('Default SEO Metadata')
                    ->schema([
                        Forms\Components\TextInput::make('default_seo_title')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('default_seo_description')
                            ->maxLength(500),
                    ])->columnSpanFull(),
            ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')
                    ->collection('logo')
                    ->circular(),
                Tables\Columns\TextColumn::make('site_name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('phone')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp_number')
                    ->searchable(),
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
            'index' => Pages\ListWebsiteSettings::route('/'),
            'create' => Pages\CreateWebsiteSetting::route('/create'),
            'edit' => Pages\EditWebsiteSetting::route('/{record}/edit'),
        ];
    }

    private static function formatLocalTimestamp(mixed $timestamp): string
    {
        if (! $timestamp) {
            return __('messages.exchange_rate_not_set');
        }

        return $timestamp->copy()->timezone(config('app.timezone', 'UTC'))->format('Y-m-d H:i:s T');
    }

    private static function formatSourceAndType(?WebsiteSetting $record): string
    {
        if (! $record) {
            return __('messages.exchange_rate_not_set');
        }

        $sourceLabel = $record->exchange_rate_source === ExchangeRateService::SOURCE_CBS
            ? __('messages.exchange_rate_source_cbs')
            : __('messages.exchange_rate_source_market');

        $typeLabel = match ($record->exchange_rate_type) {
            ExchangeRateService::TYPE_BUY => __('messages.exchange_rate_type_buy'),
            ExchangeRateService::TYPE_SELL => __('messages.exchange_rate_type_sell'),
            default => __('messages.exchange_rate_type_mid'),
        };

        return "{$sourceLabel} — {$typeLabel}";
    }
}
