<?php

namespace App\Interfaces\Services;

interface IUpdateTasksService
{
    public function updateTask($id, array $data);
}
