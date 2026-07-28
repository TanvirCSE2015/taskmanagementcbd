<?php

namespace App\Filament\Resources\Tasks\Schemas;

use App\Models\Unit;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class TaskForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make(__('formlabels.task_info'))
                    ->icon(Heroicon::Document)
                    ->schema([
                        Fieldset::make()
                        ->schema([
                            // Select::make('project_id')
                            //     ->label(__('formlabels.project'))
                            //     ->relationship('project', 'project_name')
                            //     ->searchable()
                            //     ->preload()
                            //     ->required(),
                            Select::make('task_category_id')
                                ->label(__('formlabels.category'))
                                ->relationship('category','category_name')
                                ->preload()
                                ->searchable()
                                ->required(),
                            TextInput::make('task_name')
                                ->label(__('formlabels.task_name'))
                                ->required(),
                        ])
                        ->columnSpanFull(),

                        Fieldset::make()
                        ->schema([
                            Select::make('department_id')
                                ->label(__('formlabels.department'))
                                ->relationship('department', 'dept_name')
                                ->required(),
                            Select::make('assigned_user')
                                ->label(__('formlabels.assigned_user'))
                                ->relationship('taskAssignedUser','name')
                                ->required(),
                            Select::make('created_by')
                                ->label(__('formlabels.created_by'))
                                ->relationship('taskCreatedBy','name')
                                ->required(),
                            TextInput::make('cost')
                                ->label(__('formlabels.cost'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->prefix('৳'),
                        ])
                        ->columns(4)
                        ->columnSpanFull(),
                        Fieldset::make()
                        ->schema([
                            TextInput::make('target_qty')
                                ->label(__('formlabels.target_qty'))
                                ->required()
                                ->numeric()
                                ->default(0.0),
                            Select::make('unit_id')
                                ->label(__('formlabels.unit'))
                                ->relationship('unit','unit_name')
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live(),
                            DatePicker::make('start_date')
                                ->label(__('formlabels.start_date'))
                                ->required(),
                            DatePicker::make('end_date')
                                ->label(__('formlabels.end_date'))
                                ->required(),

                        ])
                        ->columns(4),

                        Fieldset::make()
                        ->schema([
                            Select::make('status')
                                ->label(__('formlabels.status'))
                                ->options([
                                    'pending' => 'পেন্ডিং',
                                    'approved' => 'অনুমোদিত',
                                    'in_progress' => 'চলমান',
                                    'completed' => 'সম্পূর্ণ',
                                ])
                                ->default('pending')
                                ->required(),
                            Select::make('priority')
                                ->label(__('formlabels.priority'))
                                ->options(['low' => 'কম', 'medium' => 'মাঝারি', 'high' => 'উচ্চ'])
                                ->default('medium')
                                ->required(),
                            TextInput::make('current_progress')
                                ->label(__('formlabels.current_progress'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->suffix(function (Get $get) {

                                $unitId = $get('unit_id');

                                if (! $unitId) {
                                    return null;
                                }

                                return Unit::find($unitId)?->unit_name;
                            })
                            ->readonly(),
                            TextInput::make('completion_percentage')
                                ->label(__('formlabels.completion_percentage'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->postfix(' %')
                                ->readonly(),
                            // TextInput::make('weight_percentage')
                            //     ->label(__('formlabels.weight_percentage'))
                            //     ->required()
                            //     ->numeric()
                            //     ->default(0.0)
                            //     ->postfix(' %'),
                        ])
                        ->columns(4),
                        RichEditor::make('task_description')
                            ->label(__('formlabels.task_description'))
                            ->default(null)
                            ->columnSpanFull(),

                    ]),
                    Step::make(__('formlabels.attachments'))
                        ->icon(Heroicon::FolderOpen)
                        ->schema([
                            Repeater::make('taskAttachments')
                                ->label(__('formlabels.attachments'))
                                ->relationship('taskAttachments')
                                ->schema([
                                    TextInput::make('task_file_name')
                                        ->label(__('formlabels.file_name')),
                                    FileUpload::make('task_file_path')
                                        ->label(__('formlabels.file_path'))
                                        ->disk('public')
                                        ->directory('task')
                                        ->openable()
                                        ->downloadable(),
                                ])
                                ->columns(2)
                                ->defaultItems(0),
                        ])
                ])
                ->skippable()
                ->columnSpanFull()
            ]);
    }
}
