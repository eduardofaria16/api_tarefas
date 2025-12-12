<?php

namespace App\Repositorys;

use App\Interfaces\Repository\IFetchTasksRepository;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class FetchTasksRepository implements IFetchTasksRepository
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
    }
    public function all()
    {
        return Task::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }
}
