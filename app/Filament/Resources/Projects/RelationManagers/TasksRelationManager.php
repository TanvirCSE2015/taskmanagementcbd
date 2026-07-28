<?php

namespace App\Filament\Resources\Projects\RelationManagers;

use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TasksRelationManager extends RelationManager
{
    protected static string $relationship = 'tasks';

    protected static ?string $title = 'টাস্কসমূহের তথ্য';

    protected static bool $isLazy = false;


    public function getTableModelLabel(): ?string
    {
        return 'টাস্কের তথ্য';
    }


    public function getTablePluralModelLabel(): ?string
    {
        return 'টাস্ক সমূহের';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    Step::make(__('formlabels.task_info'))
                    ->icon(Heroicon::Document)
                    ->schema([
                        Fieldset::make()
                        ->schema([
                            Select::make('project_id')
                                ->label(__('formlabels.project'))
                                ->relationship('project', 'project_name')
                                ->searchable()
                                ->preload()
                                ->required(),
                            TextInput::make('task_name')
                                ->label(__('formlabels.task_name'))
                                ->required(),
                        ])
                        ->columnSpanFull(),

                        Fieldset::make()
                        ->schema([
                            Select::make('task_category_id')
                                ->label(__('formlabels.category'))
                                ->relationship('category','category_name')
                                ->required(),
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
                                ->required(),
                            TextInput::make('cost')
                                ->label(__('formlabels.cost'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->prefix('৳'),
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
                                ->default(0.0),
                                TextInput::make('completion_percentage')
                                ->label(__('formlabels.completion_percentage'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->postfix(' %'),
                            TextInput::make('weight_percentage')
                                ->label(__('formlabels.weight_percentage'))
                                ->required()
                                ->numeric()
                                ->default(0.0)
                                ->postfix(' %'),
                        ])
                        ->columns(5),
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

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('task_category_id')
                    ->numeric(),
                TextEntry::make('department.id')
                    ->label('Department'),
                TextEntry::make('assigned_user')
                    ->numeric(),
                TextEntry::make('created_by')
                    ->numeric(),
                TextEntry::make('task_name'),
                TextEntry::make('task_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('target_qty')
                    ->numeric(),
                TextEntry::make('unit_id')
                    ->numeric(),
                TextEntry::make('start_date')
                    ->date(),
                TextEntry::make('end_date')
                    ->date(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('priority')
                    ->badge(),
                TextEntry::make('current_progress')
                    ->numeric(),
                TextEntry::make('completion_percentage')
                    ->numeric(),
                TextEntry::make('weight_percentage')
                    ->numeric(),
                TextEntry::make('cost')
                    ->money(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('task_name')
            ->columns([
                TextColumn::make('project.project_name')
                    ->label(__('formlabels.project'))
                    // ->wrap()
                    ->searchable(),
                // TextColumn::make('category.category_name')
                //     ->label(__('formlabels.category'))
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('task_name')
                    ->label(__('formlabels.task_name'))
                    // ->wrap()
                    ->searchable(),
                TextColumn::make('department.dept_name')
                    ->label(__('formlabels.department'))
                    ->searchable(),
                TextColumn::make('taskAssignedUser.name')
                    ->label(__('formlabels.assigned_user'))
                    ->numeric()
                    ->sortable(),
                // TextColumn::make('taskCreatedBy.name')
                //     ->label(__('formlabels.created_by'))
                //     ->numeric()
                //     ->sortable(),

                // TextColumn::make('target_qty')
                //     ->label(__('formlabels.target_qty'))
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('unit_id')
                //     ->label(__('formlabels.unit'))
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('status')
                    ->label(__('formlabels.status'))
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'pending' => 'পেন্ডিং',
                        'approved' => 'অনুমোদিত',
                        'in_progress' => 'চলমান',
                        'completed' => 'সম্পন্ন',
                        default => $state,
                    })
                    ->badge(),
                // TextColumn::make('priority')
                //     ->label(__('formlabels.priority'))
                //     ->badge(),
                // TextColumn::make('current_progress')
                //     ->label(__('formlabels.current_progress'))
                //     ->numeric()
                //     ->suffix(fn ($record) => ' ' . ($record->unit?->unit_name ?? ''))
                //     ->sortable(),
                TextColumn::make('completion_percentage')
                    ->label(__('formlabels.completion_percentage'))
                    ->numeric()
                    ->suffix('  %')
                    ->sortable(),
                // TextColumn::make('weight_percentage')
                //     ->label(__('formlabels.weight_percentage'))
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('cost')
                    ->label(__('formlabels.cost'))
                    ->money('BDT')
                    ->sortable(),
                TextColumn::make('start_date')
                    ->label(__('formlabels.start_date'))
                    ->date()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->sortable(),
                TextColumn::make('end_date')
                    ->label(__('formlabels.end_date'))
                    ->date()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->icon('heroicon-o-plus'),
                // AssociateAction::make(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('')
                    ->tooltip('দেখুন'),
                EditAction::make()
                    ->label('')
                    ->tooltip('সম্পাদনা করুন')
                    ->url(fn ($record) => route('filament.admin.resources.tasks.edit', [
                        'record' => $record,
                    ])),
                // DissociateAction::make(),
                DeleteAction::make()
                    ->label('')
                    ->tooltip('মুছে ফেলুন'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    // DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
