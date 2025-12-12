<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\CreateTaskRequest;
use App\Interfaces\Services\ICreateTasksService;
use Illuminate\Http\Request;

class CreateTaskController extends Controller
{
    public function __construct(private readonly ICreateTasksService $createTaksService)
    {

    }
    public function __invoke(CreateTaskRequest $request):array
    {
        $request->validated();
        $task = [
            'titulo' => $request->titulo,
            'descricao' => $request->descricao,
            'status' => $request->status ?? false,
        ];

        $this->createTaksService->createTask($task);

        return [
            "message" => "Task created"
        ];
    }
}
