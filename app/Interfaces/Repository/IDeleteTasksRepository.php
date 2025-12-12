<?php

namespace App\Interfaces\Repository;

interface IDeleteTasksRepository
{
    public function findById(int $id);
    public function delete(int $id);
}
