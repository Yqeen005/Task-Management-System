<?php
namespace App\Support;
use App\Models\Task;
use App\Models\User;
use Illuminate\Notifications\Notification;

final class TaskEvents
{
    public static function log(Task $task, string $action, mixed $old = null, mixed $new = null, ?int $actor = null): void
    {
        $task->activities()->create([
            'user_id' => $actor ?? auth()->id() ?? $task->created_by,
            'action' => $action, 'old_value' => $old, 'new_value' => $new,
        ]);
    }

    public static function notify(Task $task, array $ids, Notification $notification, ?int $actor): void
    {
        if (!$actor) return; // No notifications during database seeding.
        $ids = array_unique(array_filter($ids, fn ($id) => $id && $id != $actor));
        foreach (User::query()->whereIn('id', $ids)->where('is_active', true)->get() as $recipient) {
            if ($recipient->can('view', $task)) $recipient->notify($notification);
        }
    }
}
