<?php
namespace App\Policies;
use App\Models\TaskComment;
use App\Models\User;

class CommentPolicy
{
    public function delete(User $user, TaskComment $comment): bool
    {
        return $user->is_active && ($user->role === 'admin' || $user->id == $comment->user_id)
            && $comment->task()->visibleTo($user)->exists();
    }
}
