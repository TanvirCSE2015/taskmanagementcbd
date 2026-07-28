<?php

namespace App\Filament\Resources\Departments\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('formlabels.dept_info'))
                    ->schema([
                        TextInput::make('dept_name')
                            ->label(__('formlabels.dept_name'))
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
