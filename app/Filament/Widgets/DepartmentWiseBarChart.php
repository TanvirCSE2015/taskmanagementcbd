<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class DepartmentWiseBarChart extends ChartWidget
{
    protected static bool $isLazy = false;
    protected ?string $heading = 'শাখা ভিত্তিক টাস্কসমূহের পরিসংখ্যান';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $departments = Department::withCount([
            'tasks as pending_count' => fn ($query) =>
                $query->where('status', 'pending'),

            'tasks as progress_count' => fn ($query) =>
                $query->where('status', 'in_progress'),

            'tasks as completed_count' => fn ($query) =>
                $query->where('status', 'completed'),
        ])->orderBy('dept_name')->get();

        return [
            'datasets' => [
                [
                    'label' => 'পেন্ডিং',
                    'data' => $departments->pluck('pending_count'),
                    'backgroundColor' => '#f59e0b',
                ],
                [
                    'label' => 'চলমান',
                    'data' => $departments->pluck('progress_count'),
                    'backgroundColor' => '#3b82f6',
                ],
                [
                    'label' => 'সম্পন্ন',
                    'data' => $departments->pluck('completed_count'),
                    'backgroundColor' => '#10b981',
                ],
            ],

            'labels' => $departments->pluck('dept_name'),
            'departmentIds' => $departments->pluck('id'),
        ];
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
        {
            indexAxis: 'x',

            responsive: true,
            
            onClick(event, elements, chart) {

                if (!elements.length) {
                    return;
                }

                const departmentId = chart.data.departmentIds[elements[0].index];

                const datasetIndex = elements[0].datasetIndex;

                const statuses = [
                    'pending',
                    'in_progress',
                    'completed'
                ];

                const status = statuses[datasetIndex];

                window.location.href =
                    `/admin/tasks?department=${departmentId}&status=${status}`;
            },

            onHover: (event, elements) => {

                event.native.target.style.cursor =
                    elements.length ? 'pointer' : 'default';
            },

            plugins: {
                legend: {
                    display: true
                }
                
            },

            elements: {
                bar: {
                    borderRadius: 0,
                    borderSkipped: false
                }
            },

            scales: {
                x: {
                    
                    grid: {
                        display: true,
                        color: 'rgba(37, 38, 39, 0.15)',
                        drawBorder: false,
                        borderDash: [5, 5]
                    }
                },

                y: {
                    grid: {
                        display: true,
                        color: 'rgba(37, 38, 39, 0.15)',
                        drawBorder: false,
                    }
                }
            },

            
        }
        JS);
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
