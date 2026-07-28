<?php

namespace App\Filament\Resources\TaskCategories\Tables;

use App\Helper\BanglaHelper;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TaskCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sl')
                    ->label(__('formlabels.sl'))
                    ->rowIndex()
                    ->formatStateUsing(
                        fn ($state) => BanglaHelper::en2bn($state)
                    ),
                TextColumn::make('category_name')
                    ->label(__('formlabels.category_name'))
                    ->searchable()
                    ->wrap(),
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
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
