<?php

namespace App\Services;

use App\Models\projects;
use App\Models\tasks;

class TaskService
{
    public function create (projects $project, array $data): tasks
    {
        return $project->tasks()->create($data);
    }

    public function updateStatus (tasks $task, string $status): tasks
    {
        $task->update(['status' => $status]);
        event(new TaskStatusUpdated($task));
        return $task;
    }
}