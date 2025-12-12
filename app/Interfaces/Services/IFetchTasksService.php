<?php

namespace App\Interfaces\Services;

use Symfony\Component\HttpFoundation\Request;

interface IFetchTasksService
{
    public function fetchAllTaks(Request $request);
}
