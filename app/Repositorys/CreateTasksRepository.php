<?php

namespace App\Repositorys;

use App\Interfaces\Repository\ICreateTasksRepository;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class CreateTasksRepository implements ICreateTasksRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {

    }
    public function create(array $task):Task
    {
        return Task::create([
            'user_id' => 1,
            'titulo' => $task['titulo'],
            'descricao' => $task['descricao'],
            'status' => $task['status'] ?? false,
        ]);
    }
}
