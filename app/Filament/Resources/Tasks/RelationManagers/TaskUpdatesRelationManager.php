<?php

namespace App\Filament\Resources\Tasks\RelationManagers;


use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TaskUpdatesRelationManager extends RelationManager
{
    protected static string $relationship = 'taskUpdates';

    protected static ?string $title = 'হালনাগাদের তথ্য';

    protected static bool $isLazy = false;


    public function getTableModelLabel(): ?string
    {
        return 'হালনাগাদের তথ্য';
    }


    public function getTablePluralModelLabel(): ?string
    {
        return 'হালনাগাদের তথ্য';
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Fieldset::make('টাস্কের বর্তমান অবস্থা')
                ->schema([
                    TextInput::make('target_qty_preview')
                    ->label('লক্ষ্যমাত্রা')
                    ->readOnly()
                    ->dehydrated(false)
                    ->formatStateUsing(fn () => $this->ownerRecord->target_qty)
                    ->suffix(fn () => $this->ownerRecord->unit?->unit_name),

                TextInput::make('current_progress_preview')
                    ->label('বর্তমান অগ্রগতি')
                    ->readOnly()
                    ->dehydrated(false)
                    ->formatStateUsing(fn () => $this->ownerRecord->current_progress)
                    ->suffix(fn () => $this->ownerRecord->unit?->unit_name),

                TextInput::make('completion_percentage_preview')
                    ->label('সম্পন্নের হার')
                    ->suffix('%')
                    ->readOnly()
                    ->dehydrated(false)
                    ->formatStateUsing(fn () => $this->ownerRecord->completion_percentage),
                ])
                ->columnSpanFull()
                ->columns(3),
                 Fieldset::make('টাস্কের হালনাগাদ করুন')
                ->schema([
                    
                    TextInput::make('update_title')
                        ->label(__('formlabels.update_title'))
                        ->required(),
                    Grid::make()
                        ->schema([
                        TextInput::make('progress_increment')
                        ->label(__('formlabels.progress_increment'))
                        ->required()
                        ->suffix(fn () => $this->ownerRecord->unit?->unit_name)
                        ->numeric()
                        ->live()
                        ->rule(function (?Model $record) {

                            return function ($attribute, $value, $fail) use ($record) {

                                $task = $this->ownerRecord;

                                $remaining = $record
                                    ? $task->target_qty - ($task->current_progress - $record->progress_increment)
                                    : $task->target_qty - $task->current_progress;

                                if ($value > $remaining) {
                                    $fail("অগ্রগতি {$remaining} {$task->unit?->unit_name} এর বেশি হতে পারবে না।");
                                }
                            };
                        })
                        // ->maxValue(function (?Model $record) {

                        //     $task = $this->ownerRecord;

                        //     if ($record) {

                        //         return $task->target_qty
                        //             - ($task->current_progress - $record->progress_increment);
                        //     }

                        //     return $task->target_qty - $task->current_progress;
                        // })
                        ->afterStateUpdated(function ($state, Set $set, ?Model $record) {

                                $task = $this->ownerRecord;
                                $currentTotal = 0;
                                if ($record) {

                                    // Edit

                                    $currentTotal =
                                        ($task->current_progress - $record->progress_increment)
                                        + (float)$state;

                                } else {

                                    // Create

                                    $currentTotal =
                                        $task->current_progress
                                        + (float)$state;
                                }

                                if ($currentTotal > $task->target_qty) {
                                    $currentTotal = $task->target_qty;
                                }
                                    $completion = $task->target_qty > 0
                                    ? round(($currentTotal / $task->target_qty) * 100, 2)
                                    : 0;

                                $set('current_total_progress', $currentTotal);

                                    $set('current_progress_preview', $currentTotal);
                                $set('completion_percentage_preview', $completion);

                            })
                        ->default(0.0),
                        TextInput::make('current_total_progress')
                            ->label(__('formlabels.current_total_progress'))
                            ->suffix(fn () => $this->ownerRecord->unit?->unit_name)
                            ->required()
                            ->numeric()
                            ->default(0.0),
                    ]),

                    RichEditor::make('remarks')
                        ->label(__('formlabels.remarks'))
                        ->default(null)
                        ->columnSpanFull(),
                    FileUpload::make('update_file_path')
                        ->label(__('formlabels.file_path'))
                        ->disk('public')
                        ->directory('task/taskUpdate')
                        ->openable()
                        ->downloadable()
                        ->columnSpanFull(),
                ])
                ->columnSpanFull()

            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('update_title')
            ->columns([
                TextColumn::make('update_title')
                    ->label(__('formlabels.update_title'))
                    ->html()
                    ->sortable(),
                TextColumn::make('progress_increment')
                    ->label(__('formlabels.progress_increment'))
                    ->numeric()
                    ->suffix(fn ($record) => ' ' . $record->task?->unit?->unit_name)
                    ->sortable(),
                TextColumn::make('current_total_progress')
                    ->label(__('formlabels.current_total_progress'))
                    ->numeric()
                    ->suffix(fn ($record) => ' ' . $record->task?->unit?->unit_name)
                    ->sortable(),
                TextColumn::make('update_file_path')
                    ->label(__('formlabels.file_path'))
                    ->url(fn ($record) => 'https://testingdcb.com/storage/'. $record->update_file_path)
                    ->openUrlInNewTab(),

                TextColumn::make('taskUpdatedBy.name')
                    ->label(__('formlabels.updated_by'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('formlabels.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('formlabels.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->icon(Heroicon::Plus)
                     ->after(function () {
                        redirect(request()->header('Referer'));
                    }),
                // AssociateAction::make(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('')
                    ->tooltip('সম্পাদনা করুন')
                    ->after(function () {
                        redirect(request()->header('Referer'));
                    }),
                // DissociateAction::make(),
                DeleteAction::make()
                    ->label('')
                    ->tooltip('মুছে ফেলুন')
                    ->after(function () {
                        redirect(request()->header('Referer'));
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
