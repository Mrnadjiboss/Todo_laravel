<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(): JsonResponse
    {
        $userId = Auth::id();

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'User not authenticated'
            ], 401);
        }

        $tasks = Task::where('user_id', $userId)
            ->with('subtasks')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $tasks
        ]);
    }

    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'completed' => false
        ]);

        $task->load('subtasks');

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully',
            'data' => $task
        ], 201);
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task): JsonResponse
    {
        // Check if the user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task->update($request->only(['title', 'completed']));
        $task->load('subtasks');

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully',
            'data' => $task
        ]);
    }

    /**
     * Toggle the completion status of the specified task.
     */
    public function toggle(Task $task): JsonResponse
    {
        // Check if the user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task->update(['completed' => !$task->completed]);
        $task->load('subtasks');

        return response()->json([
            'success' => true,
            'message' => 'Task status toggled',
            'data' => $task
        ]);
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task): JsonResponse
    {
        // Check if the user owns this task
        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        $task->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully'
        ]);
    }

    /**
     * Clear all completed tasks for the authenticated user.
     */
    public function clearCompleted(): JsonResponse
    {
        $deletedCount = Task::where('user_id', Auth::id())
            ->where('completed', true)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => "$deletedCount completed task(s) cleared",
            'deleted_count' => $deletedCount
        ]);
    }
}
