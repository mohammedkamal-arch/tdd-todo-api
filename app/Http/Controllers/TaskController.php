<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;

class TaskController extends Controller
{
    public function create(CreateTaskRequest $request)
    {
        $data = $request->all();
        $task = $request->user()->tasks()->create($data);

        return response()->json($task->refresh(), 201);
    }
}
