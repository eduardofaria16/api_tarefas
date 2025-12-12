<?php

namespace App\Repositorys;

use App\Interfaces\Repository\IDeleteTasksRepository;
use App\Models\Task;

class DeleteTasksRepository implements IDeleteTasksRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    public function findById(int $id)
    {
        return Task::find($id);
    }

    public function delete(int $id)
    {
        return Task::destroy($id);
    }
}
