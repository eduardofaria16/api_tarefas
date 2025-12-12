<?php

namespace App\Interfaces\Repository;

interface IUpdateTasksRepository
{
    public function update($id, array $data);
}
