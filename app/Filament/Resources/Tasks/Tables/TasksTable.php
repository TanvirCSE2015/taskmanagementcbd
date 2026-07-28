<?php

namespace App\Filament\Resources\Tasks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('project.project_name')
                //     ->label(__('formlabels.project'))
                //     ->searchable(),
                // TextColumn::make('category.category_name')
                //     ->label(__('formlabels.category'))
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('task_name')
                    ->label(__('formlabels.task_name'))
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
                TextColumn::make('start_date')
                    ->label(__('formlabels.start_date'))
                    ->date()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('end_date')
                    ->label(__('formlabels.end_date'))
                    ->date()
                    ->sortable(),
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
                    ->sortable()
                    ->suffix(' %'),
                // TextColumn::make('weight_percentage')
                //     ->label(__('formlabels.weight_percentage'))
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('cost')
                    ->label(__('formlabels.cost'))
                    ->money('BDT')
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
            ->recordActions([
                EditAction::make()
                    ->label('')
                    ->tooltip('সম্পাদনা করুন'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
