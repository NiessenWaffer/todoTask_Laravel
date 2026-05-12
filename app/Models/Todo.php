<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Todo extends Model
{
    protected $fillable = [
        'title',
        'description',
        'category_id',
        'due_date',
        'priority',
        'completed_at',
        'is_recurring',
        'recurrence_pattern',
        'reminder_sent_at',
        'remind_me',
    ];

    protected function casts(): array
    {
        return [
            'due_date'         => 'date',
            'completed_at'     => 'datetime',
            'is_recurring'     => 'boolean',
            'reminder_sent_at' => 'datetime',
            'remind_me'        => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Subtask::class)->orderBy('order')->orderBy('id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'todo_tag');
    }

    public function isCompleted(): bool
    {
        return $this->completed_at !== null;
    }

    /**
     * Calculate the next due date based on recurrence pattern.
     * Uses today as the base if no due_date is set.
     */
    public function nextDueDate(): \Carbon\Carbon
    {
        $base = $this->due_date ?? now()->startOfDay();

        return match ($this->recurrence_pattern) {
            'daily'   => $base->copy()->addDay(),
            'weekly'  => $base->copy()->addWeek(),
            'monthly' => $base->copy()->addMonth(),
            default   => $base->copy()->addDay(),
        };
    }

    /**
     * Count of completed subtasks.
     */
    public function completedSubtasksCount(): int
    {
        return $this->subtasks->filter(fn($s) => $s->isCompleted())->count();
    }
}
