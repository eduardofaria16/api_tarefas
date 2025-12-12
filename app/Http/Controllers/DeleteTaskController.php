<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\DeleteTaskRequest;
use App\Interfaces\Repository\IDeleteTasksRepository;
use App\Interfaces\Services\IDeleteTasksService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;

class DeleteTaskController extends Controller
{
    public function __construct(readonly IDeleteTasksService $deleteTasks)
    {

    }
    public function __invoke(DeleteTaskRequest $request, $id): JsonResponse
    {
        try {
            $this->deleteTasks->deleteTask($id);

            return response()->json([
                'message' => 'Tarefa excluída com sucesso'
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 403);
        }
    }
}
