<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use App\Models\Subtask;

class TaskPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Users can view their own tasks list
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Any authenticated user can create tasks
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can manage subtasks of this task.
     */
    public function manageSubtasks(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    /**
     * Determine whether the user can update a subtask.
     */
    public function updateSubtask(User $user, Subtask $subtask): bool
    {
        return $user->id === $subtask->task->user_id;
    }

    /**
     * Determine whether the user can delete a subtask.
     */
    public function deleteSubtask(User $user, Subtask $subtask): bool
    {
        return $user->id === $subtask->task->user_id;
    }
}
