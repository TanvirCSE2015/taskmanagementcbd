<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class AllTaskDoughnutChart extends ChartWidget
{
    protected ?string $heading = 'সকল টাস্কের অবস্থা';
    protected static bool $isLazy = false;
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        $counts = Task::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'datasets' => [
                [
                    'data' => [
                        $counts['pending'] ?? 0,
                        $counts['in_progress'] ?? 0,
                        $counts['completed'] ?? 0,
                        $counts['approved'] ?? 0,
                        $counts['stopped'] ?? 0,
                    ],

                    'backgroundColor' => [
                        '#F59E0B',
                        '#3B82F6',
                        '#10B981',
                        '#8B5CF6',
                        '#EF4444',
                    ],
                ],
            ],

            'labels' => [
                'পেন্ডিং',
                'চলমান',
                'সম্পন্ন',
                'অনুমোদিত',
                'বন্ধ',
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    // protected function getOptions(): RawJs
    // {
    //     return RawJs::make(<<<'JS'
    //     {
    //         responsive: true,

    //         rotation: -90,
    //         circumference: 180,

    //         cutout: '65%',

    //         plugins: {
    //             legend: {
    //                 position: 'bottom'
    //             }
    //         }
    //     }
    //     JS);
    // }

    protected function getOptions(): RawJs
    {
        return RawJs::make(<<<'JS'
        {
            responsive: true,

            cutout: '55%',
            
            onClick(event, elements, chart) {

                if (!elements.length) {
                    return;
                }

                const index = elements[0].index;

                const statuses = [
                    'pending',
                    'in_progress',
                    'completed',
                    'approved',
                    'stopped'
                ];

                window.location.href = `/admin/tasks?status=${statuses[index]}`;
            },

            onHover: (event, elements) => {

                event.native.target.style.cursor =
                    elements.length ? 'pointer' : 'default';
            },

            plugins: {
                legend: {
                    position: 'right',

                    labels: {
                        usePointStyle: true,
                        pointStyle: 'rect',
                        padding: 20,

                        generateLabels(chart) {

                            const labels = chart.data.labels;
                            const colors = chart.data.datasets[0].backgroundColor;
                            const data = chart.data.datasets[0].data;

                            return labels.map((label, index) => ({
                                text: `${label} (${data[index]})`,
                                fillStyle: colors[index],
                                strokeStyle: colors[index],
                                lineWidth: 0,
                                hidden: false,
                                index: index,
                            }));
                        }
                    }
                },

                tooltip: {
                    callbacks: {
                        label(context) {

                            const value = context.raw;

                            const total = context.dataset.data.reduce((a,b)=>a+b,0);

                            const percentage = ((value / total) * 100).toFixed(1);

                            return `${context.label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
        JS);
    }
}
