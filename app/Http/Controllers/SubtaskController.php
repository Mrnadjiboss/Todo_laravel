<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Subtask;
use App\Http\Requests\StoreSubtaskRequest;
use App\Http\Requests\UpdateSubtaskRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubtaskController extends Controller
{
    /**
     * Store a newly created subtask.
     */
    public function store(Request $request): JsonResponse
    {
        // Validate the request
        $request->validate([
            'task_id' => 'required|exists:tasks,id',
            'title' => 'required|string|min:1|max:255'
        ]);

        // Check if the user owns the parent task
        $task = Task::findOrFail($request->task_id);

        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Create the subtask
        $subtask = $task->subtasks()->create([
            'title' => $request->title,
            'completed' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Subtask created successfully',
            'data' => $subtask
        ], 201);
    }

    /**
     * Update the specified subtask.
     */
    public function update(Request $request, Subtask $subtask): JsonResponse
    {
        // Check if the user owns the parent task
        $task = $subtask->task;

        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Validate the request
        $request->validate([
            'title' => 'sometimes|string|min:1|max:255',
            'completed' => 'sometimes|boolean'
        ]);

        // Update the subtask
        $subtask->update($request->only(['title', 'completed']));

        return response()->json([
            'success' => true,
            'message' => 'Subtask updated successfully',
            'data' => $subtask
        ]);
    }

    /**
     * Toggle the completion status of the specified subtask.
     */
    public function toggle(Subtask $subtask): JsonResponse
    {
        // Check if the user owns the parent task
        $task = $subtask->task;

        if ($task->user_id !== Auth::id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 403);
        }

        // Toggle the completion status
     $subtask->update(['completed' => !$subtask->completed]);

    return response()->json([
        'success' => true,
        'message' => 'Subtask status toggled',
        'data' => [
            'id' => $subtask->id,
            'task_id' => $subtask->task_id,
            'title' => $subtask->title,
            'completed' => $subtask->completed // Make sure this is included
        ]
    ]);
    }

    /**
     * Remove the specified subtask.
     */
public function destroy($id): JsonResponse
{
    $subtask = Subtask::find($id);

    if (!$subtask) {
        return response()->json([
            'success' => false,
            'message' => 'Subtask not found'
        ], 404);
    }

    // Load the task relationship
    $task = Task::find($subtask->task_id);

    if (!$task) {
        return response()->json([
            'success' => false,
            'message' => 'Parent task not found'
        ], 404);
    }

    if ($task->user_id !== Auth::id()) {
        return response()->json([
            'success' => false,
            'message' => 'Unauthorized'
        ], 403);
    }

    $subtask->delete();

    return response()->json([
        'success' => true,
        'message' => 'Subtask deleted successfully'
    ]);
}
}
