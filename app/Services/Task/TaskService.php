<?php

namespace App\Services\Task;

use App\Models\Task;
use App\Services\Task\ITaskService;
use Illuminate\Database\Eloquent\Collection;

class TaskService implements ITaskService
{

    public function getAll(): Collection
    {
        return Task::all();
    }

    public function create(array $data): Task
    {
        return Task::create($data);
    }

    public function findById(int $id): ?Task
    {
        return Task::find($id);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task): ?bool
    {
        return $task->delete();
    }
}
