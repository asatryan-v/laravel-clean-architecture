<?php

namespace App\Http\Controllers;

use App\DTO\TaskData;
use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;

class TaskController extends Controller
{
    public function __construct(
        private TaskService $service
    ) {}

    public function index()
    {
        return TaskResource::collection($this->service->list());
    }

    public function store(TaskStoreRequest $request)
    {
        $task = $this->service->create(TaskData::fromRequest($request));
        return new TaskResource($task);
    }

    public function update(TaskUpdateRequest $request, Task $task)
    {
        $task = $this->service->update($task, TaskData::fromRequest($request));
        return new TaskResource($task);
    }

    public function complete(Task $task)
    {
        $task = $this->service->markCompleted($task);
        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $this->service->delete($task);
        return response()->noContent();
    }
}
