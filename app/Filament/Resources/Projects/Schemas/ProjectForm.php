<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make(__('formlabels.project_details'))
                    ->icon(Heroicon::ShoppingBag)
                    ->schema([
                        TextInput::make('project_name')
                            ->label(__('formlabels.project_name'))
                            ->required(),
                        Fieldset::make()
                            ->schema([
                                Select::make('department_id')
                                    ->label(__('formlabels.department'))
                                    ->relationship('department', 'dept_name')
                                    ->required(),
                                Select::make('assigned_user')
                                    ->label(__('formlabels.assigned_user'))
                                    ->relationship('assignedUser', 'name')
                                    ->required(),
                                Select::make('created_by')
                                    ->label(__('formlabels.created_by'))
                                    ->relationship('createdBy', 'name')
                                    ->required(),
                                DatePicker::make('start_date')
                                    ->label(__('formlabels.start_date'))
                                    ->required(),
                                DatePicker::make('end_date')
                                    ->label(__('formlabels.end_date'))
                                    ->required(),
                            ])
                            ->columns(5),


                        Fieldset::make()
                            ->schema([
                                TextInput::make('current_progress')
                                    ->label(__('formlabels.current_progress'))
                                    ->required()
                                    ->numeric()
                                    ->default(0.0)
                                    ->suffix('%'),
                                TextInput::make('completion_percentage')
                                    ->label(__('formlabels.completion_percentage'))
                                    ->required()
                                    ->numeric()
                                    ->default(0.0)
                                    ->suffix('%'),
                                TextInput::make('budget')
                                    ->label(__('formlabels.budget'))
                                    ->required()
                                    ->numeric()
                                    ->default(0.0)
                                    ->suffix('৳'),

                                Select::make('status')
                                    ->label(__('formlabels.status'))
                                    ->options([
                                        'pending' => 'পেন্ডিং',
                                        'approved' => 'অনুমোদিত',
                                        'in_progress' => 'চলমান',
                                        'completed' => 'সম্পন্ন',
                                    ])
                                    ->default('pending')
                                    ->required(),
                                Select::make('priority')
                                    ->label(__('formlabels.priority'))
                                    ->options(['low' => 'কম', 'medium' => 'মাঝারি', 'high' => 'উচ্চ'])
                                    ->default('medium')
                                    ->required(),
                            ])
                            ->columns(5),
                            RichEditor::make('project_description')
                            ->label(__('formlabels.project_description'))
                            ->default(null)
                            ->columnSpanFull(),
                    ]),
                    Step::make(__('formlabels.attachments'))
                        ->icon(Heroicon::FolderOpen)
                        ->schema([
                            Repeater::make(__('formlabels.attachments'))
                                ->label(__('formlabels.attachments'))
                                ->relationship('attachments')
                                ->schema([
                                     Grid::make(2)
                                        ->schema([
                                            TextInput::make('file_name')
                                            ->label(__('formlabels.file_name'))
                                            ->required(),
                                            FileUpload::make('budget')
                                            ->label(__('formlabels.file_path'))
                                            ->disk('public')
                                            ->directory('project')
                                            ->openable()
                                            ->downloadable()
                                            ->required()
                                        ])
                                ])
                                ->defaultItems(0)
                        ])

                ])
                ->skippable()
                ->columnSpanFull()
            ]);
    }
}
