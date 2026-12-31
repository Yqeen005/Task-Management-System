<?php
namespace App\Observers;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAssigned;
use App\Notifications\TaskStatusChanged;
use App\Support\TaskEvents;

class TaskObserver
{
    public function creating(Task $task): void
    {
        if ($task->status === 'completed') $task->completed_at = now();
    }

    public function created(Task $task): void
    {
        TaskEvents::log($task, 'created');
        if ($task->assigned_to) $this->assignment($task, null);
    }

    public function updating(Task $task): void
    {
        if ($task->isDirty('status')) $task->completed_at = $task->status === 'completed' ? now() : null;
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('status')) {
            TaskEvents::log($task, 'status_changed', $task->getOriginal('status'), $task->status);
            $managers = User::where('department_id', $task->department_id)->where('role', 'manager')->pluck('id')->all();
            TaskEvents::notify($task, [$task->created_by, ...$managers], new TaskStatusChanged($task), auth()->id());
        }
        if ($task->wasChanged('assigned_to')) $this->assignment($task, $task->getOriginal('assigned_to'));
        $fields = array_intersect(array_keys($task->getChanges()), ['title','description','priority','due_date','department_id']);
        if ($fields) TaskEvents::log($task, 'updated', null, implode(', ', $fields));
    }

    private function assignment(Task $task, mixed $old): void
    {
        TaskEvents::log($task, 'assigned', $old, $task->assigned_to);
        TaskEvents::notify($task, [$task->assigned_to], new TaskAssigned($task), auth()->id());
    }

    public function deleted(Task $task): void
    {
        if (!$task->isForceDeleting()) TaskEvents::log($task, 'deleted');
    }

    public function restored(Task $task): void
    {
        TaskEvents::log($task, 'restored');
    }
}
