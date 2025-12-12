<?php

namespace App\Services;

use App\Interfaces\Repository\IFetchTasksRepository;
use App\Interfaces\Services\IFetchTasksService;
use App\Models\Task;
use Exception;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Request;

class FetchTasksService implements IFetchTasksService
{
    /**
     * Create a new class instance.
     */
    public function __construct(readonly IFetchTasksRepository $repository)
    {}

    public function fetchAllTaks(Request $request)
    {
        try {
            return $this->repository->all();

        } catch (Exception $exception) {

            return response()->json(['error' => $exception->getMessage()], 500);
        }
    }
}
