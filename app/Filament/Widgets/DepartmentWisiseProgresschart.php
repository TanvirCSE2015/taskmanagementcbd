<?php

namespace App\Filament\Widgets;

use App\Models\Department;
use App\Models\TaskUpdate;
use Filament\Support\RawJs;
use Carbon\Carbon;

use Filament\Widgets\ChartWidget;

class DepartmentWisiseProgresschart extends ChartWidget
{
    protected ?string $heading = 'শাখা ভিত্তিক অগ্রগতির হার';
    protected static bool $isLazy = false;
    protected static ?int $sort =3;

     protected function getFilters(): ?array
    {
        $currentYear = now()->month >= 7
            ? now()->year
            : now()->year - 1;

        $filters = [];

        for ($i = 2025; $i <= now()->year; $i++) {
            $start =  $i;
            $end = $start + 1;

            $filters["{$start}-{$end}"] = "{$start}-{$end}";
        }

        return array_reverse($filters, true);
    }

    protected function getData(): array
    {
        $filter = $this->filter;

        if (!$filter) {
            $startYear = now()->month >= 7
                ? now()->year
                : now()->year - 1;

            $endYear = $startYear + 1;
        } else {
            [$startYear, $endYear] = explode('-', $filter);
        }

        $startDate = Carbon::create($startYear, 7, 1)->startOfDay();
        $endDate = Carbon::create($endYear, 6, 30)->endOfDay();

        $departments = Department::withAvg([
            'tasks as completion_avg' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('updated_at', [$startDate, $endDate]);
            }
        ], 'completion_percentage')
            ->orderBy('dept_name')
            ->get();

        $labels = [];
        $departmentIds=[];
        $data = [];
        $colors = [];

        $palette = [
            '#2563EB',
            '#16A34A',
            '#9333EA',
            '#0891B2',
            '#F97316',
            '#EC4899',
            '#84CC16',
            '#0F766E',
        ];

        foreach ($departments as $index => $department) {

            $labels[] = $department->dept_name;
            $departmentIds[] = $department->id;

            $data[] = round($department->completion_avg ?? 0, 2);

            $colors[] = $palette[$index % count($palette)];
        }

        return [
            'datasets' => [
                [
                    'label' => 'অগ্রগতির হার (%)',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'borderColor' => $colors,
                    'borderWidth' => 1,
                    'borderRadius' => 8,
                ],
            ],
            'labels' => $labels,
            'departmentIds' => $departmentIds,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
        {
            responsive: true,
            maintainAspectRatio: false,
            
            onClick(event, elements, chart) {

                if (!elements.length) {
                    return;
                }

                const departmentId = chart.data.departmentIds[elements[0].index];

                window.location.href =
                    `/admin/tasks?department=${departmentId}`;
            },

            onHover: (event, elements) => {

                event.native.target.style.cursor =
                    elements.length ? 'pointer' : 'default';
            },

            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context){
                            return context.parsed.y + '%';
                        }
                    }
                }
            },

            scales: {

                y: {
                    beginAtZero: true,
                    max: 100,

                    ticks: {
                        callback: function(value){
                            return value + '%';
                        }
                    }
                }
            }
        }
        JS);
    }
}
