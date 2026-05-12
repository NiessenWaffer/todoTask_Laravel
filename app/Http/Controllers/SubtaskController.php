<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSubtaskRequest;
use App\Models\Subtask;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;

class SubtaskController
{
    /**
     * Store a new subtask for the given todo.
     */
    public function store(StoreSubtaskRequest $request, Todo $todo): RedirectResponse
    {
        // Ensure the todo belongs to the authenticated user
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        // Set order to the next available position
        $nextOrder = $todo->subtasks()->max('order') + 1;

        $todo->subtasks()->create([
            'title' => $request->title,
            'order' => $nextOrder,
        ]);

        return redirect()->route('todos.show', $todo);
    }

    /**
     * Toggle subtask completion status.
     */
    public function toggle(Todo $todo, Subtask $subtask): RedirectResponse
    {
        // Ensure the todo belongs to the authenticated user
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $subtask->update([
            'completed_at' => $subtask->isCompleted() ? null : now(),
        ]);

        return redirect()->route('todos.show', $todo);
    }

    /**
     * Delete a subtask.
     */
    public function destroy(Todo $todo, Subtask $subtask): RedirectResponse
    {
        // Ensure the todo belongs to the authenticated user
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $subtask->delete();

        return redirect()->route('todos.show', $todo);
    }
}
