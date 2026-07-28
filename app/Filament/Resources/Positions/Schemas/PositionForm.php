<?php

namespace App\Filament\Resources\Positions\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PositionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('formlabels.position_info'))
                    ->schema([
                        TextInput::make('position_name')
                            ->label(__('formlabels.position_name'))
                            ->required(),
                        RichEditor::make('description')
                            ->label(__('formlabels.description'))
                            ->default(null)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull()
                    ->columns(2),
            ]);
    }
}
