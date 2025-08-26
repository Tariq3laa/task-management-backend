<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\TaskRequest;
use App\Http\Resources\TaskResource;

class TaskController extends Controller
{
    public function index()
    {
        // Return the tasks as a JSON response
        return TaskResource::collection(Task::paginate(10));
    }

    public function store(TaskRequest $request) 
    {
        // Store new task to DB
        Task::create($request->validated());

        // Return success response as json
        return response()->json(['message' => 'Task Created Successfully'], 201);
    }
}
