<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Task extends Model
{
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function taskAssignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user');
    }

    public function taskCreatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function taskUpdates(): HasMany
    {
        return $this->hasMany(TaskUpdate::class);
    }

    public function taskAttachments(): HasMany
    {
        return $this->hasMany(TaskAttachment::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TaskCategory::class, 'task_category_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
    public function unit(): BelongsTo
    {
         return $this->belongsTo(Unit::class);
    }
    
     protected static function booted(): void
    {
        static::saving(function (Task $task) {

           $task->completion_percentage = $task->target_qty > 0
                ? round(($task->current_progress / $task->target_qty) * 100, 2)
                : 0;
        });
    }

    // protected static function booted(): void
    // {
    //     static::saved(function (Task $task) {

    //         $project = $task->project;

    //         $progress = $project->tasks
    //             ->sum(fn ($task) =>
    //                 ($task->completion_percentage * $task->weight_percentage) / 100
    //             );

    //         $project->update([
    //             'completion_percentage' => round($progress, 2),
    //             'current_progress' => round($progress, 2),
    //         ]);
    //     });

    //     static::deleted(function (Task $task) {

    //         $project = $task->project;

    //         $progress = $project->tasks()
    //             ->sum(
    //                 DB::raw(
    //                     '(completion_percentage * weight_percentage) / 100'
    //                 )
    //             );

    //         $project->update([
    //             'completion_percentage' => round($progress, 2),
    //             'current_progress' => round($progress, 2),
    //         ]);
    //     });
    // }
}
