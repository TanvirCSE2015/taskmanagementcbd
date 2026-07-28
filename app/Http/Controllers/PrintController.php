<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class PrintController extends Controller
{
    public function PrintAllTasks(Request $request)
    {
        $department = $request->input('department');
        $status = $request->input('status');

        $tasks=Task::query()
            ->when($department, function ($query) use ($department) {
                $query->where('department_id', $department);
            })
            ->when($status, function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->get();
        $departmentName = $department ? \App\Models\Department::find($department)?->dept_name : null;
        $pending = $tasks->where('status', 'pending')->count();
        $inProgress = $tasks->where('status', 'in_progress')->count();
        $completed = $tasks->where('status', 'completed')->count();
        $percentage = $tasks->count() > 0 ? ($tasks->avg('completion_percentage')) : 0;
        return view('reports.all_tasks_report', compact('tasks', 'department', 'status', 'departmentName', 'pending', 'inProgress', 'completed', 'percentage'));
    }
    
    
    public function PrintSingleTask(Request $request)
    {
        $taskId = $request->input('task_id');
        $task = Task::query()->with('department', 'taskAssignedUser','taskCreatedBy','taskUpdates','unit')->find($taskId);

        if (!$task) {
            return redirect()->back()->with('error', 'Task not found.');
        }

        return view('reports.single_task_report', compact('task'));
    }
}
