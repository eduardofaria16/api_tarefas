<?php

namespace App\Services;

use App\Interfaces\Repository\ICreateTasksRepository;
use App\Interfaces\Services\ICreateTasksService;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class CreateTasksService implements ICreateTasksService
{
    /**
     * Create a new class instance.
     */
    public function __construct(readonly ICreateTasksRepository $repository)
    {
        //
    }

    public function createTask(array $task)
    {
        try {
            $task = $this->repository->create($task);

            return response()->json([
                'success' => true,
                'message' => 'Tarefa criada com sucesso',
                'data' => $task,
            ], 201);

        } catch (\Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao criar tarefa',
                'error' => $exception->getMessage(),
            ], 500);
        }


    }
}
