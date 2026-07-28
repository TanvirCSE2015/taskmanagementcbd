<?php

namespace App\Filament\Resources\Units\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('formlabels.unit_info'))
                    ->schema([
                        TextInput::make('unit_name')
                            ->label(__('formlabels.unit_name'))
                            ->required(),
                        RichEditor::make('description')
                            ->label(__('formlabels.description'))
                            ->default(null)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
