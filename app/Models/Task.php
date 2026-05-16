<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    // Allow mass assignment for these columns
    protected $fillable = ['project_id', 'user_id', 'task_name', 'is_completed'];

    // A task belongs to a specific project
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // A task is assigned to a specific user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

