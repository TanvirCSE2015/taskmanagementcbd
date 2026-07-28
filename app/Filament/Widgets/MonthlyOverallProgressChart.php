<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use App\Models\TaskUpdate;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class MonthlyOverallProgressChart extends ChartWidget
{
     protected ?string $heading = 'মাস ভিত্তিক সামগ্রিক অগ্রগতি';

    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    // protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $banglaMonths = [
            1  => 'জানু',
            2  => 'ফেব',
            3  => 'মার্চ',
            4  => 'এপ্রিল',
            5  => 'মে',
            6  => 'জুন',
            7  => 'জুলাই',
            8  => 'আগ',
            9  => 'সেপ্টে',
            10 => 'অক্টো',
            11 => 'নভে',
            12 => 'ডিসে',
        ];

        $labels = [];
        $progress = [];

        $months = collect();

        // Last 6 months including current month
        for ($i = 5; $i >= 0; $i--) {
            $months->push(now()->subMonths($i));
        }

        foreach ($months as $date) {

            $month = $date->month;
            $year = $date->year;

            $tasks = Task::with([
                'taskUpdates' => function ($query) use ($year, $month) {
                    $query->whereYear('created_at', $year)
                        ->whereMonth('created_at', $month)
                        ->latest('created_at');
                }
            ])->get();

            $averagePercentage = $tasks
                ->filter(function ($task) {
                    return $task->target_qty > 0 ;
                })
                ->avg(function ($task) {
                    $latestUpdate = $task->taskUpdates->first();
                    if (!$latestUpdate) {
                        return 0;
                    }
                    return ($latestUpdate?->current_total_progress / $task->target_qty) * 100;
                });

            $labels[] = $banglaMonths[$month];
            $progress[] = round($averagePercentage ?? 0, 2);
        }

        return [
            'labels' => $labels,

            'datasets' => [
                [
                    'label' => 'সামগ্রিক অগ্রগতি (%)',
                    'data' => $progress,
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22,163,74,.15)',
                    'fill' => true,
                    'tension' => .4,
                    'pointRadius' => 6,
                    'pointHoverRadius' => 7,
                    'pointBackgroundColor' => '#16a34a',
                    'pointBorderColor' => '#16a34a',
                    'pointBorderWidth' => 2,
                    'borderWidth' => 3,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
        {
            responsive: true,
            maintainAspectRatio: false,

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
