<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project_name')
                    ->wrap()
                    ->label(__('formlabels.project_name'))
                    ->searchable(),
                TextColumn::make('department.dept_name')
                    ->label(__('formlabels.department'))
                    ->searchable(),
                TextColumn::make('assignedUser.name')
                    ->label(__('formlabels.assigned_user'))
                    ->searchable(),
                // TextColumn::make('createdBy.name')
                //     ->label(__('formlabels.created_by'))
                //     ->searchable(),

                TextColumn::make('start_date')
                    ->label(__('formlabels.start_date'))
                    ->date()
                    ->sortable(),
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
                TextColumn::make('current_progress')
                    ->label(__('formlabels.current_progress'))
                    ->numeric()
                    ->suffix('  %')
                    ->sortable(),
                // TextColumn::make('completion_percentage')
                //     ->label(__('formlabels.completion_percentage'))
                //     ->numeric()
                //     ->sortable(),
                // TextColumn::make('budget')
                //     ->label(__('formlabels.budget'))
                //     ->numeric()
                //     ->sortable(),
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
