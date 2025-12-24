<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Status;

class TaskController extends Controller
{
    //
    public function CreateTask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "description" => ["required", "string"],
            "status_id" => ["required", "exists:statuses,id"],
            "assigned_user_id" => ["required", "exists:users,id"]
        ]);
        if ($validator->fails()) {
            return response()->json([
                "message" => $validator->errors()
            ], 400);
        }
        $task = Task::create([
            "description" => $request->description,
            "status_id" => $request->status,
            "assigned_user_id" => $request->assigned_user_id
        ]);
        return response([
            "success" => true,
            "message" => "Task created successfully",
            "data" => [
                "task" => $task
            ]
        ], 201);
    }
    public function updateTask(Request $request)
    {
        $validator = Validator::make($request->all(), [
            "task_id" => ["required", "exists:tasks,id"],
            "description" => ["sometimes", "string"],
            "status_id" => ["sometimes", "exists:statuses,id"]
        ]);
        if ($validator->fails()) {
            response()->json([
                "message" => $validator->errors()
            ], 400);
        }
        $task = Task::find($request->task_id);
        if ($request->has("description")) {
            $task->description = $request->description;
        }
        if ($request->has("status_id")) {
            $task->status_id = $request->status_id;
        }
        $task->save();
        return response([
            "success" => true,
            "message" => "task updated successfully",
            "data" => [
                "task" => $task->fresh()
            ]
        ]);
    }
    public function deleteTask($id)
    {
        $task = Task::find($id);

        if (!$task) {
            return response([
                "success" => false,
                "message" => "This task is non-existent"
            ], 400);
        }
        $task->delete();
        return response([
            "success" => true,
            "message" => "Task deleted successfully"
        ], 204);
    }
    public function findTask(Request $request)
    {
        $query = Task::query();

        if ($request->filled('id')) {
            $query->where('id', $request->id);
        }

        if ($request->filled('status')) {
            $status = Status::where('name', $request->status)->first();

            if ($status) {
                $query->where('status_id', $status->id);
            } else {
                return response([
                    "success" => false,
                    "message" => "Status not found",
                    "data" => []
                ], 404);
            }
        }

        $tasks = $query->get();

        return response([
            "success" => true,
            "message" => "tasks queried successfully",
            "data" => [
                "task" => $tasks
            ]
        ], 200);
    }
}
