<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

#[\Illuminate\Database\Eloquent\Attributes\ObservedBy([\App\Observers\TaskObserver::class])]
class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'department_id',
        'created_by',
        'assigned_to',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return ['due_date' => 'date', 'completed_at' => 'datetime'];
    }

    public function scopeOverdue($query)
    {
        return $query->whereDate('due_date', '<', today())->whereNotIn('status', ['completed', 'cancelled']);
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date->lt(today()) && !in_array($this->status, ['completed', 'cancelled']);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function comments()
    {
        return $this->hasMany(TaskComment::class);
    }

    public function activities()
    {
        return $this->hasMany(TaskActivity::class);
    }
public function scopeVisibleTo($query, User $user)
{
    if (!$user->is_active) {
        return $query->whereRaw('1 = 0');
    }

    if ($user->role === 'admin') {
        return $query;
    }

    if ($user->role === 'manager' && $user->department_id !== null) {
        return $query->where('department_id', $user->department_id);
    }

    if ($user->role === 'employee') {
        return $query->where(function ($q) use ($user) {
            $q->where('assigned_to', $user->id)
              ->orWhere('created_by', $user->id);
        });
    }

    return $query->whereRaw('1 = 0');
}
    }
