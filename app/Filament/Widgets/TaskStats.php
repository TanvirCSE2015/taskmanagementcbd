<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TaskStats extends StatsOverviewWidget
{
    protected static bool $isLazy = false;
   
    protected function getStats(): array
    {
       
        $stats = Task::selectRaw("
            COUNT(*) as total,
            SUM(status='completed') as completed,
            SUM(status='in_progress') as in_progress,
            AVG(completion_percentage) as average_progress
        ")
        ->first();

        return [
             Stat::make('সর্বমোট টাস্ক', self::en2bn($stats->total))
                ->description('সিস্টেমে মোট টাস্ক')
                ->icon('heroicon-o-clipboard-document-list')
                ->color('primary')
                ->chart([5, 8, 10, 15, 18, 22, 30]),

            Stat::make('সম্পন্ন টাস্ক', self::en2bn($stats->completed))
                ->description('সফলভাবে সম্পন্ন হয়েছে')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->chart([7, 2, 10, 3, 15, 4, 17]),

            Stat::make('চলমান টাস্ক', self::en2bn($stats->in_progress))
                ->description('বর্তমানে চলমান')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->chart([30,5, 8, 10, 15, 18, 22]),

            Stat::make(
                    'গড় অগ্রগতি',
                    self::en2bn(number_format($stats->average_progress ?? 0, 2)) . '%'
                )
                ->description('সকল টাস্কের গড় অগ্রগতি')
                ->icon('heroicon-o-chart-bar')
                ->chart([1, 2, 4, 3, 7, 4, 11])
                ->color('danger'),
        ];
    }

    public function en2bn($number): string
    {
        $en = ['0','1','2','3','4','5','6','7','8','9','January','February','March','April','May','June','July','August','September','October','November','December'];
        $bn = ['০','১','২','৩','৪','৫','৬','৭','৮','৯','জানুয়ারি','ফেব্রুয়ারি','মার্চ','এপ্রিল','মে','জুন','জুলাই','আগস্ট','সেপ্টেম্বর','অক্টোবর','নভেম্বর','ডিসেম্বর'];
        return str_replace($en, $bn, $number);
    }
}
