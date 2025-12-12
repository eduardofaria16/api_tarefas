<?php

namespace App\Services;

use App\Interfaces\Repository\IUpdateTasksRepository;
use App\Interfaces\Services\IUpdateTasksService;

class UpdateTasksService implements IUpdateTasksService
{
    /**
     * Create a new class instance.
     */
    public function __construct(readonly IUpdateTasksRepository $repository)
    {
        //
    }

    public function updateTask($id, array $data)
    {
        try {
           return $this->repository->update($id,$data);

        }catch (\Exception $exception){
            return $exception->getMessage();
        }
    }
}
