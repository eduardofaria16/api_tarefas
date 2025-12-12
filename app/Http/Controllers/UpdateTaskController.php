<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\UpdateTaskRequest;
use App\Interfaces\Services\IUpdateTasksService;
use App\Services\UpdateTasksService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class UpdateTaskController extends Controller
{
    public function __construct(readonly IUpdateTasksService $updateTasksService)
    {

    }

    public function __invoke(UpdateTaskRequest $request, int $id): JsonResponse
    {
        try {
            $task = $this->updateTasksService->updateTask($id, [
                'titulo' => $request->titulo,
                'descricao' => $request->descricao,
                'status' => $request->status,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Tarefa atualizada com sucesso',
                'data' => $task,
            ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tarefa não encontrada',
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar tarefa',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
