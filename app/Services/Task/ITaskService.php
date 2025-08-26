<?php

namespace App\Services\Task;

use App\Models\Task;
use Illuminate\Database\Eloquent\Collection;

interface ITaskService
{
    public function getAll(): Collection;
    public function create(array $data): Task; // Можно использовать DTO или другую структуру данных для наличия более строгой типизации значений
    public function findById(int $id): ?Task;
    public function update(Task $task, array $data): Task;
    public function delete(Task $task): ?bool;
}
