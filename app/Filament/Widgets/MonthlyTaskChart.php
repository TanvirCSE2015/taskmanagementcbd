<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Carbon\Carbon;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class MonthlyTaskChart extends ChartWidget
{
    protected ?string $heading = 'মাস ভিত্তিক টাস্কের অগ্রগতি';
    protected static bool $isLazy = false;
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 7;

    protected function getType(): string
    {
        return 'bar';
    }

    // protected function getData(): array
    // {
    //     $banglaMonths = [
    //         1  => 'জানু',
    //         2  => 'ফেব',
    //         3  => 'মার্চ',
    //         4  => 'এপ্রিল',
    //         5  => 'মে',
    //         6  => 'জুন',
    //         7  => 'জুলাই',
    //         8  => 'আগ',
    //         9  => 'সেপ্টে',
    //         10 => 'অক্টো',
    //         11 => 'নভে',
    //         12 => 'ডিসে',
    //     ];

    //     $labels = [];
    //     $targetData = [];
    //     $progressData = [];
    //     $completionRate = [];

    //     $year = now()->year;

    //     foreach ($banglaMonths as $month => $name) {

    //         $totalTasks = Task::whereYear('start_date', $year)
    //             ->whereMonth('start_date', $month)
    //             ->count();

    //         $completedTasks = Task::whereYear('start_date', $year)
    //             ->whereMonth('start_date', $month)
    //             ->where('status', 'completed')
    //             ->count();

    //         $rate = $totalTasks > 0
    //             ? round(($completedTasks / $totalTasks) * 100, 2)
    //             : 0;

    //         $labels[] = $name;
    //         $targetData[] = $totalTasks;
    //         $progressData[] = $completedTasks;
    //         $completionRate[] = $rate;
    //     }

    //     return [
    //         'labels' => $labels,

    //         'datasets' => [

    //             [
    //                 'type' => 'bar',
    //                 'label' => 'লক্ষ্যমাত্রা',
    //                 'data' => $targetData,
    //                 'backgroundColor' => '#2563eb',
    //                 'borderRadius' => 6,
    //                 'barPercentage' => 0.7,
    //                 'categoryPercentage' => 0.6,
    //                 'yAxisID' => 'y',
    //             ],

    //             [
    //                 'type' => 'bar',
    //                 'label' => 'অগ্রগতি',
    //                 'data' => $progressData,
    //                 'backgroundColor' => '#22c55e',
    //                 'borderRadius' => 6,
    //                 'barPercentage' => 0.7,
    //                 'categoryPercentage' => 0.6,
    //                 'yAxisID' => 'y',
    //             ],

    //             [
    //                 'type' => 'line',
    //                 'label' => 'সম্পন্নের হার (%)',
    //                 'data' => $completionRate,
    //                 'borderColor' => '#f59e0b',
    //                 'backgroundColor' => '#f59e0b',
    //                 'fill' => false,
    //                 'tension' => 0.4,
    //                 'pointRadius' => 5,
    //                 'pointHoverRadius' => 7,
    //                 'pointBackgroundColor' => '#f59e0b',
    //                 'pointBorderColor' => '#f59e0b',
    //                 'yAxisID' => 'percentage',
    //             ],
    //         ],
    //     ];
    // }
    // protected function getData(): array
    // {
    //     $banglaMonths = [
    //         1  => 'জানু',
    //         2  => 'ফেব',
    //         3  => 'মার্চ',
    //         4  => 'এপ্রিল',
    //         5  => 'মে',
    //         6  => 'জুন',
    //         7  => 'জুলাই',
    //         8  => 'আগ',
    //         9  => 'সেপ্টে',
    //         10 => 'অক্টো',
    //         11 => 'নভে',
    //         12 => 'ডিসে',
    //     ];

    //     $labels = [];
    //     $targetData = [];
    //     $progressData = [];
    //     $completionRate = [];

    //     // Last 6 months including current month
    //     $months = collect();

    //     for ($i = 7; $i >= 0; $i--) {
    //         $months->push(now()->subMonths($i));
    //     }

    //     foreach ($months as $date) {
    //         $month = $date->month;
    //         $year = $date->year;

    //         $monthStart = Carbon::create($year, $month, 1)->startOfMonth();
    //         $monthEnd   = Carbon::create($year, $month, 1)->endOfMonth();

    //         $totalTasks = Task::query()
    //             ->whereDate('start_date', '<=', $monthEnd)
    //             ->whereDate('end_date', '>=', $monthStart)
    //             ->where(function ($query) use ($monthEnd) {
    //                 $query->whereNull('completed_at')
    //                     ->orWhereDate('completed_at', '>', $monthEnd);
    //             })
    //             ->count();

    //         $completedTasks = Task::query()
    //             ->whereNotNull('completed_at')
    //             ->whereBetween('completed_at', [$monthStart, $monthEnd])
    //             ->count();

    //         $rate = $totalTasks > 0
    //             ? round(($completedTasks / $totalTasks) * 100, 2)
    //             : 0;

    //         $labels[] = $banglaMonths[$month];
    //         $targetData[] = $totalTasks;
    //         $progressData[] = $completedTasks;
    //         $completionRate[] = $rate;
    //     }

    //     return [
    //         'labels' => $labels,

    //         'datasets' => [
    //             [
    //                 'type' => 'bar',
    //                 'label' => 'লক্ষ্যমাত্রা',
    //                 'data' => $targetData,
    //                 'backgroundColor' => 'rgba(37, 99, 235, 0.6)',
    //                 'borderRadius' => 6,
    //                 'yAxisID' => 'y',
    //             ],
    //             [
    //                 'type' => 'bar',
    //                 'label' => 'অগ্রগতি',
    //                 'data' => $progressData,
    //                 'backgroundColor' => 'rgba(34, 197, 94, 0.6)',
    //                 'borderRadius' => 6,
    //                 'yAxisID' => 'y',
    //             ],
    //             [
    //                 'type' => 'line',
    //                 'label' => 'সম্পন্নের হার (%)',
    //                 'data' => $completionRate,
    //                 'borderColor' => 'rgba(245, 158, 11, 0.9)',
    //                 'backgroundColor' => 'rgba(245, 158, 11, 0.9)',
    //                 'fill' => false,
    //                 'tension' => 0.4,
    //                 'pointRadius' => 5,
    //                 'yAxisID' => 'percentage',
    //             ],
    //         ],
    //     ];
    // }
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
        $targetData = [];
        $progressData = [];
        $completionRate = [];

        
        $months = collect();

        for ($i = 7; $i >= 0; $i--) {
            $months->push(now()->subMonths($i)->startOfMonth());
        }

        $tasks = Task::select([
            'id',
            'start_date',
            'end_date',
            'completed_at',
        ])->get();

        foreach ($months as $date) {

            $monthKey = $date->format('Y-m');

            $labels[] = $banglaMonths[$date->month];

            $target = 0;
            $progress = 0;

            foreach ($tasks as $task) {

                $startMonth = \Carbon\Carbon::parse($task->start_date)->format('Y-m');
                $endMonth   = \Carbon\Carbon::parse($task->end_date)->format('Y-m');

                // Progress
                if ($task->completed_at) {

                    $completedMonth = \Carbon\Carbon::parse($task->completed_at)->format('Y-m');

                    if ($completedMonth === $monthKey) {
                        $progress++;
                    }
                }

                // Start-End এর বাইরে হলে Skip
                if ($monthKey < $startMonth || $monthKey > $endMonth) {
                    continue;
                }

                // Completed Month থেকে Target এ থাকবে না
                if ($task->completed_at) {

                    $completedMonth = \Carbon\Carbon::parse($task->completed_at)->format('Y-m');

                    if ($monthKey >= $completedMonth) {
                        continue;
                    }
                }

                $target++;
            }

            $targetData[] = $target;
            $progressData[] = $progress;

            $completionRate[] = $target > 0
                ? round(($progress / $target) * 100, 2)
                : 0;
        }

        return [
            'labels' => $labels,
            'datasets' => [
                [
                    'type' => 'bar',
                    'label' => 'লক্ষ্যমাত্রা',
                    'data' => $targetData,
                    'backgroundColor' => 'rgba(37,99,235,.6)',
                    'borderRadius' => 6,
                    'yAxisID' => 'y',
                ],
                [
                    'type' => 'bar',
                    'label' => 'অগ্রগতি',
                    'data' => $progressData,
                    'backgroundColor' => 'rgba(34,197,94,.6)',
                    'borderRadius' => 6,
                    'yAxisID' => 'y',
                ],
                [
                    'type' => 'line',
                    'label' => 'সম্পন্নের হার (%)',
                    'data' => $completionRate,
                    'borderColor' => 'rgba(245,158,11,.9)',
                    'backgroundColor' => 'rgba(245,158,11,.9)',
                    'fill' => false,
                    'tension' => .4,
                    'pointRadius' => 5,
                    'yAxisID' => 'percentage',
                ],
            ],
        ];
    }


    


    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
        {
            responsive: true,
            maintainAspectRatio: false,

            interaction: {
                mode: 'index',
                intersect: false
            },

            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        usePointStyle: true,
                        boxWidth: 10
                    }
                },
                tooltip: {
                    mode: 'index',
                    intersect: false
                }
            },

            scales: {

                y: {
                    beginAtZero: true,
                    position: 'left',
                    
                    title: {
                        display: false
                    }
                },

                percentage: {
                    beginAtZero: true,
                    max: 100,
                    position: 'right',

                    grid: {
                        drawOnChartArea: false
                    },

                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            }
        }
        JS);
    }
}
