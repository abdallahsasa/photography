<?php

namespace App\Filament\Resources\PackageAddonResource\Pages;

use App\Filament\Resources\PackageAddonResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\Translatable;

class CreatePackageAddon extends CreateRecord
{
    use Translatable;

    protected static string $resource = PackageAddonResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\LocaleSwitcher::make(),
        ];
    }
}
