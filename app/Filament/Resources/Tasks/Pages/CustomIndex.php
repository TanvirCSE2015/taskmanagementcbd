<?php

namespace App\Filament\Resources\Tasks\Pages;

use App\Filament\Resources\Tasks\TaskResource;
use App\Models\Department;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Components\Grid;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Support\Icons\Heroicon;

class CustomIndex extends Page implements HasTable,HasForms
{
    use InteractsWithTable, InteractsWithForms;
    protected static string $resource = TaskResource::class;

    protected string $view = 'filament.resources.tasks.pages.custom-index';

    public ?int $department = null;
    public ?string $status = null;

    public function getTitle(): string
    {
        return __('তালিকা');
    }

    public function mount()
    {
        $this->department = request()?->input('department');
        $this->status = request()?->input('status');
    }
    
    protected function getFormSchema(): array
    {
        return [
            Grid::make(4)
                ->schema([
                    Select::make('department')
                        ->label(__('formlabels.department'))
                        ->options(function () {return Department::all()->pluck('dept_name', 'id');})
                        ->live()
                        ->afterStateUpdated(fn()=> $this->resetTable()),
                    Select::make('status')
                        ->label(__('formlabels.status'))
                        ->options([
                            'pending' => 'পেন্ডিং',
                            'in_progress' => 'চলমান',
                            'completed' => 'সম্পন্ন',
                        ])
                        ->searchable()
                        ->live()
                        ->afterStateUpdated(fn()=> $this->resetTable()), 
                ]),
        ];
    }

    protected function getTableQuery()
    {
        $query = TaskResource::getEloquentQuery();

        if ($this->department) {
            $query->where('department_id', $this->department);
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('task_name')
                ->label(__('formlabels.task_name'))
                ->searchable()
                ->url(fn ($record) => route('filament.admin.resources.tasks.edit', $record)),
            TextColumn::make('department.dept_name')
                ->label(__('formlabels.department'))
                ->searchable(),
            TextColumn::make('taskAssignedUser.name')
                ->label(__('formlabels.assigned_user'))
                ->numeric()
                ->sortable(),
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
                TextColumn::make('completion_percentage')
                    ->label(__('formlabels.completion_percentage'))
                    ->numeric()
                    ->sortable()
                    ->suffix(' %'),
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
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('নতুন টাস্ক')
                ->icon(Heroicon::Plus)
                ->tooltip('নতুন টাস্ক তৈরি করুন'),
                // ->url(fn ($record) => route('filament.resources.tasks.edit', $record)),
        ];
    }

    protected function getTableHeaderActions(): array
    {
        return [
            Action::make('print')
                ->label('রিপোর্ট প্রিন্ট')
                ->icon(Heroicon::Printer)
                ->tooltip('রিপোর্ট প্রিন্ট করুন')
                ->color('success')
                ->url(fn () => route('all.report',
                    ['department' => $this->department, 'status' => $this->status]))
                ->openUrlInNewTab(),
        ];
    }

    protected function getTableActions(): array
    {
        return [
            EditAction::make()
                ->label('')
                ->tooltip('সম্পাদনা করুন'),
                // ->url(fn ($record) => route('filament.resources.tasks.edit', $record)),
            Action::make('single_print')
                ->label('')
                ->icon(Heroicon::Printer)
                ->tooltip('রিপোর্ট প্রিন্ট করুন')
                ->color('success')
                ->url(fn ($record) => route('single.report',
                    ['task_id' => $record->id]))
                ->openUrlInNewTab(),
        ];
    }
}
