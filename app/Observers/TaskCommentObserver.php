<?php
namespace App\Observers;
use App\Models\TaskComment;
use App\Notifications\NewTaskComment;
use App\Support\TaskEvents;

class TaskCommentObserver
{
    public function created(TaskComment $comment): void
    {
        $task = $comment->task()->firstOrFail();
        TaskEvents::log($task, 'commented', null, $comment->body, $comment->user_id);
        TaskEvents::notify($task, [$task->assigned_to, $task->created_by], new NewTaskComment($task), auth()->id());
    }
}
