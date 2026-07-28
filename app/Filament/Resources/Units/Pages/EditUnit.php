<?php

namespace App\Filament\Resources\Units\Pages;

use App\Filament\Resources\Units\UnitResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditUnit extends EditRecord
{
    protected static string $resource = UnitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('ইউনিট মুছে ফেলুন')
                ->icon(Heroicon::Trash),
        ];
    }

    protected  function getRedirectUrl(): string
    {
        return static::getResource()::getUrl('index');
    }
}
