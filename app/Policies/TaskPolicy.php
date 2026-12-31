<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->is_active &&
            in_array($user->role, ['admin', 'manager', 'employee']);
    }

    public function view(User $user, Task $task): bool
    {
        if (!$user->is_active) {
            return false;
        }

        return match ($user->role) {
            'admin' => true,
            'manager' => $user->department_id !== null &&
                $user->department_id == $task->department_id,
            'employee' => $user->id == $task->assigned_to ||
                $user->id == $task->created_by,
            default => false,
        };
    }

    public function create(User $user): bool
    {
        return $user->is_active &&
            ($user->role === 'admin' ||
            ($user->role === 'manager' &&
            $user->department_id !== null));
    }

    public function update(User $user, Task $task): bool
    {
        return $user->is_active &&
            ($user->role === 'admin' ||
            ($user->role === 'manager' &&
            $this->view($user, $task)));
    }

    public function delete(User $user, Task $task): bool
    {
        return $this->update($user, $task);
    }

    public function assign(User $user, Task $task, User $assignee): bool
    {
        if (!$user->is_active) {
            return false;
        }

        return $this->update($user, $task) && $assignee->is_active
            && $assignee->role === 'employee'
            && $assignee->department_id == $task->department_id;
    }

    public function updateStatus(User $user, Task $task): bool
    {
        return $user->is_active &&
            ($this->update($user, $task) ||
            ($user->role === 'employee' &&
            $user->id == $task->assigned_to));
    }

    public function comment(User $user, Task $task): bool
    {
        return $this->view($user, $task);
    }

    public function viewTrash(User $user): bool
    {
        return $this->create($user);
    }

    public function restore(User $user, Task $task): bool
    {
        return $task->trashed() && $this->delete($user, $task);
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $this->restore($user, $task);
    }
}
