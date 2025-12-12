<?php

namespace App\Interfaces\Repository;

use App\Models\Task;

interface ICreateTasksRepository
{
    public function create(array $task): Task;
}
