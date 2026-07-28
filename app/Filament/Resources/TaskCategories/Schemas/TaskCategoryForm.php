<?php

namespace App\Filament\Resources\TaskCategories\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TaskCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('formlabels.category_info'))
                    ->schema([
                        TextInput::make('category_name')
                            ->label(__('formlabels.category_name'))
                            ->required()
                            ->columnSpanFull(),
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
