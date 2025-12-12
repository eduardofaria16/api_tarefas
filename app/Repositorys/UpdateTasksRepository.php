<?php

namespace App\Repositorys;

use App\Interfaces\Repository\IUpdateTasksRepository;
use App\Models\Task;

class UpdateTasksRepository implements IUpdateTasksRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function update($id, array $data): Task
    {
        $task = Task::where('id', $id)
            ->where('user_id', 1) // ← Depois trocar por Auth::id()
            ->firstOrFail(); // Lança 404 se não encontrar

        $task->update([
            'titulo' => $data['titulo'] ?? $task->titulo,
            'descricao' => $data['descricao'] ?? $task->descricao,
            'status' => isset($data['status']) ? (bool)$data['status'] : $task->status,
        ]);

        return $task->fresh();
    }

}
