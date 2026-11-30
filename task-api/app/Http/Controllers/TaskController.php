<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request) {

        $tasks = $request->user()->tasks()->get();
        return response()->json([
            'tasks' => $tasks,
            'count' => $tasks->count()
        ]);
    }

    public function store(Request $request) {
        $validators = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean'
        ]);

//        $task = Task::create($validators);
        $task = $request->user()->tasks()->create($validators);
        return response()->json($task, 201);
    }

    public function show(Task $task) {

        if($task->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized access to this task',
            ], 403);
        }

        return response()->json($task);
    }

    public function update(Request $request, Task $task) {

        if($task->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized access to this task',
            ], 403);
        }

        $validators = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'is_completed' => 'boolean'
        ]);




        $task->update($validators);

//        dd([
//            'method' => $request->method(),
//            'incoming' => $request->all(),
//            'validated' => $validators,
//            'task_before' => $task->toArray(),
//            'task_after' => $task->toArray(),
//        ]);
        return response()->json($task);
    }

    public function destroy(Task $task) {
        if($task->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Unauthorized access to this task',
            ], 403);
        }

        $task->delete();
        return response()->json("Task deleted successfully", 204);
    }
}
