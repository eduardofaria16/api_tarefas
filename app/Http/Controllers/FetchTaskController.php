<?php

namespace App\Http\Controllers;

use App\Http\Requests\Task\FetchTaskRequest;
use App\Interfaces\Services\IFetchTasksService;

class FetchTaskController extends Controller
{
    public function __construct(private readonly IFetchTasksService $fetchTaksService)
    {

    }
    public function __invoke(FetchTaskRequest $request):array
    {
        $tasks = $this->fetchTaksService->fetchAllTaks($request);

        return [
            "tasks" => $tasks,
        ];
    }
}
