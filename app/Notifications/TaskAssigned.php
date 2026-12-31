<?php
namespace App\Notifications;
use App\Models\Task;
use Illuminate\Notifications\Notification;

class TaskAssigned extends Notification
{
    public function __construct(public Task $task) {}
    public function via(object $notifiable): array { return ['database']; }
    public function toArray(object $notifiable): array
    {
        return ['task_id'=>$this->task->id, 'title'=>$this->task->title,
            'message'=>'تم إسناد مهمة إليك', 'url'=>route('tasks.show', $this->task, false)];
    }
}
