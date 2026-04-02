<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTaskRequest;
use App\Http\Resources\TaskResource;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create(CreateTaskRequest $request)
    {
        $data = $request->all();
        $task = $request->user()->tasks()->create($data);

        return response()->json($task->refresh(), 201);
    }

    public function getAll(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $tasks = $request->user()->tasks()->paginate($perPage);

        return TaskResource::collection($tasks);
    }
}
