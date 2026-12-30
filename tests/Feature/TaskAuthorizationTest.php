<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Task;
use App\Policies\TaskPolicy;
use Tests\TestCase;

class TaskAuthorizationTest extends TestCase
{
    public function test_admin_can_view_task(): void
    {
        $user = new User();
        $user->role = 'admin';
        $user->is_active = true;

        $task = new Task();

        $this->assertTrue(
            (new TaskPolicy())->view($user, $task)
        );
    }

    public function test_employee_can_view_assigned_task(): void
    {
        $user = new User();
        $user->id = 1;
        $user->role = 'employee';
        $user->is_active = true;

        $task = new Task();
        $task->assigned_to = 1;
        $task->created_by = 2;

        $this->assertTrue(
            (new TaskPolicy())->view($user, $task)
        );
    }

    public function test_employee_cannot_view_other_task(): void
    {
        $user = new User();
        $user->id = 1;
        $user->role = 'employee';
        $user->is_active = true;

        $task = new Task();
        $task->assigned_to = 2;
        $task->created_by = 3;

        $this->assertFalse(
            (new TaskPolicy())->view($user, $task)
        );
    }
}