<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Widgets\Widget;

class TaskGanttChart extends Widget
{
    protected string $view = 'filament.widgets.task-gantt-chart';

    protected int|string|array $columnSpan = 'full';

    protected static bool $isLazy = false;

    protected static ?int $sort = 5;

    protected function getViewData(): array
    {
        
        $tasks = Task::with('taskAssignedUser')
            ->orderBy('start_date')
            ->get()
            ->map(function (Task $task) {

                $color = match ($task->status) {
                    'completed'   => '#22c55e',
                    'in_progress' => '#3b82f6',
                    'pending'     => '#f59e0b',
                    'stopped'     => '#ef4444',
                    default       => '#94a3b8',
                };
        $cssClass = match ($task->status) {
                    'completed'   => '#22c55e',
                    'in_progress' => '#3b82f6',
                    'pending'     => '#f59e0b',
                    'stopped'     => '#ef4444',
                    default       => '',
                };

                return [
                    'id' => $task->id,
                    'name' => $task->task_name,
                    'start' => $task->start_date,
                    'end' => $task->end_date,
                    'progress' => (int) $task->completion_percentage,
                    'custom_class' => $cssClass,
                    'color' => $color,
                    'assigned_to' => $task->taskAssignedUser?->name,
                    'status' => $task->status,
                ];
            });

        return [
            'tasks' => $tasks,
        ];
    }
}
