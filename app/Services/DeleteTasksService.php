<?php

namespace App\Services;

use App\Interfaces\Repository\IDeleteTasksRepository;
use App\Interfaces\Services\IDeleteTasksService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;

class DeleteTasksService implements IDeleteTasksService
{
    /**
     * Create a new class instance.
     */
    public function __construct(readonly IDeleteTasksRepository $repository)
    {
        //
    }

    public function deleteTask(int $id)
    {
        $user = Auth::user();

        $task = $this->repository->findById($id);

        if (!$task) {
            throw new ModelNotFoundException("Tarefa não encontrada.");
        }

        if ($task->user_id !== $user['id']) {
            throw new \Exception("Você não tem permissão para excluir esta tarefa.");
        }

        return $this->repository->delete($id);
    }
}
