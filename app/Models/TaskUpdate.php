<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Override;

class TaskUpdate extends Model
{
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function taskUpdatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    protected static function booted(): void
    {
        // Create + Update এর আগে
        static::saving(function (TaskUpdate $record) {

            $record->updated_by = Auth::id();

            $task = $record->task;

            if ($record->exists) {

                $oldIncrement = (float) $record->getOriginal('progress_increment') ?? 0;

                $record->current_total_progress =
                    ($task->current_progress - $oldIncrement)
                    + (float) $record->progress_increment;

            } else {

                $record->current_total_progress =
                    $task->current_progress
                    + (float) $record->progress_increment;
            }
        });

        //After Create + Update
        static::saved(function (TaskUpdate $record) {

            $task = $record->task;

            $task->current_progress = $record->current_total_progress;

            $task->completion_percentage =
                $task->target_qty > 0
                    ? round(
                        ($task->current_progress / $task->target_qty) * 100,
                        2
                    )
                    : 0;
                    
            if ($task->target_qty > 0 && $task->current_progress >= $task->target_qty) {
                $task->status = 'completed';

                if (is_null($task->completed_at)) {
                    $task->completed_at = now();
                }
            } else {

                $task->status = 'in_progress';
                $task->completed_at = null;
            }

            $task->save();
        });

        // Delete এর সময়
        // static::deleted(function (TaskUpdate $record) {

        //     $task = $record->task;

        //     $task->current_progress -= (float) $record->progress_increment;

        //     if ($task->current_progress < 0) {
        //         $task->current_progress = 0;
        //     }

        //     $task->completion_percentage =
        //         $task->target_qty > 0
        //             ? round(
        //                 ($task->current_progress / $task->target_qty) * 100,
        //                 2
        //             )
        //             : 0;

        //     $task->save();
        // });
        static::deleted(function (TaskUpdate $record) {

            $task = $record->task;

            // Update task total progress
            $task->current_progress -= (float) $record->progress_increment;

            if ($task->current_progress < 0) {
                $task->current_progress = 0;
            }

            $task->completion_percentage =
                $task->target_qty > 0
                    ? round(($task->current_progress / $task->target_qty) * 100, 2)
                    : 0;
            
            if ($task->target_qty > 0 && $task->current_progress >= $task->target_qty) {
                $task->status = 'completed';

                if (is_null($task->completed_at)) {
                    $task->completed_at = now();
                }
            } else {

                $task->status = 'in_progress';
                $task->completed_at = null;
            }

            $task->save();


            // Recalculate remaining TaskUpdates
            $runningTotal = 0;

            $task->taskUpdates()
                ->orderBy('id')
                ->get()
                ->each(function ($update) use (&$runningTotal) {

                    $runningTotal += (float) $update->progress_increment;

                    $update->updateQuietly([
                        'current_total_progress' => $runningTotal,
                    ]);

                });

        });
    }
}
