<?php

namespace App\Services;

use App\DTO\TaskData;
use App\Models\Task;
use App\Repositories\TaskRepository;

class TaskService
{
    public function __construct(
        private TaskRepository $repo
    ) {}

    public function list()
    {
        return $repo->list();
    }

    public function create(TaskData $data): Task
    {
        return $this->repo->store([
            'title'       => $data->title,
            'description' => $data->description,
        ]);
    }

    public function update(Task $task, TaskData $data): Task
    {
        return $this->repo->update($task, [
            'title'       => $data->title,
            'description' => $data->description,
        ]);
    }

    public function markCompleted(Task $task): Task
    {
        $task->update(['is_completed' => true]);
        return $task;
    }

    public function delete(Task $task): void
    {
        $this->repo->delete($task);
    }
}
