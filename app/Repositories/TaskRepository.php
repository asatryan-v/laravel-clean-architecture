<?php

namespace App\Repositories;

use App\Models\Task;

class TaskRepository
{
    public function list()
    {
        return Task::latest()->paginate(10);
    }

    public function store(array $data): Task
    {
        return Task::create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }
}

