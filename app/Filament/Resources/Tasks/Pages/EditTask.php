<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Override;

class EditTask extends EditRecord
{
    protected static string $resource = TaskResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->icon(Heroicon::Trash),
             Action::make('single_print')
                ->label('প্রিন্ট করুন')
                ->icon(Heroicon::Printer)
                ->color('success')
                ->url(fn ($record) => route('single.report',
                    ['task_id' => $record->id]))
                ->openUrlInNewTab(),
        ];
    }


    protected function getRedirectUrl(): ?string
    {
        return $this->getResource()::getUrl('index');
    }
}
