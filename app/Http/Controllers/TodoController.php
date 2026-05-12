<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTodoRequest;
use App\Http\Requests\UpdateTodoRequest;
use App\Models\Tag;
use App\Models\Todo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TodoController
{
    /**
     * Show all todos for the authenticated user.
     */
    public function index(Request $request): View
    {
        $categories = auth()->user()->categories;
        $userTags   = auth()->user()->tags;

        $query = auth()->user()->todos()->with('category', 'subtasks', 'tags');

        // Search by title
        if ($search = $request->query('search')) {
            $query->where('title', 'like', '%' . $search . '%');
        }

        // Filter by status (all, active, completed)
        $status = $request->query('status', 'all');
        if ($status === 'active') {
            $query->whereNull('completed_at');
        } elseif ($status === 'completed') {
            $query->whereNotNull('completed_at');
        }

        // Filter by category
        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        // Filter by priority
        if ($priority = $request->query('priority')) {
            $query->where('priority', $priority);
        }

        // Filter by tag
        if ($tagId = $request->query('tag')) {
            $query->whereHas('tags', fn($q) => $q->where('tags.id', $tagId));
        }

        // Sorting
        $sort  = $request->query('sort', 'created_at');
        $order = $request->query('order', 'desc');

        $allowedSorts = ['title', 'due_date', 'priority', 'created_at'];
        if (!in_array($sort, $allowedSorts)) {
            $sort = 'created_at';
        }

        $order = in_array($order, ['asc', 'desc']) ? $order : 'desc';

        if ($sort === 'priority') {
            $query->orderByRaw("CASE
                WHEN priority = 'high' THEN 1
                WHEN priority = 'medium' THEN 2
                WHEN priority = 'low' THEN 3
                ELSE 4
            END " . ($order === 'asc' ? 'ASC' : 'DESC'));
        } elseif ($sort === 'due_date') {
            $query->orderByRaw("CASE WHEN due_date IS NULL THEN 1 ELSE 0 END")
                  ->orderBy($sort, $order);
        } else {
            $query->orderBy($sort, $order);
        }

        $todos = $query->get();

        return view('todos.index', compact('todos', 'categories', 'userTags', 'status', 'sort', 'order'));
    }

    /**
     * Store a new todo.
     */
    public function store(StoreTodoRequest $request): RedirectResponse
    {
        $isRecurring = $request->boolean('is_recurring');

        $todo = auth()->user()->todos()->create([
            'title'              => $request->title,
            'description'        => $request->description,
            'category_id'        => $request->category_id,
            'due_date'           => $request->due_date,
            'priority'           => $request->priority,
            'is_recurring'       => $isRecurring,
            'recurrence_pattern' => $isRecurring ? $request->recurrence_pattern : null,
            'remind_me'          => $request->boolean('remind_me', true),
        ]);

        // Sync tags
        $todo->tags()->sync($this->resolveTagIds($request->tags));

        return redirect()->route('todos.index');
    }

    /**
     * Toggle todo completion status.
     * If the todo is recurring and being completed, spawn the next occurrence.
     */
    public function toggle(Todo $todo): RedirectResponse
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $wasCompleted = $todo->isCompleted();

        $todo->update([
            'completed_at' => $wasCompleted ? null : now(),
        ]);

        // Spawn next occurrence only when marking as COMPLETE (not when un-completing)
        if (!$wasCompleted && $todo->is_recurring && $todo->recurrence_pattern) {
            $next = auth()->user()->todos()->create([
                'title'              => $todo->title,
                'description'        => $todo->description,
                'category_id'        => $todo->category_id,
                'due_date'           => $todo->nextDueDate(),
                'priority'           => $todo->priority,
                'is_recurring'       => true,
                'recurrence_pattern' => $todo->recurrence_pattern,
            ]);

            // Copy tags to the new todo
            $next->tags()->sync($todo->tags->pluck('id')->toArray());
        }

        return redirect()->route('todos.index');
    }

    /**
     * Show a single todo with its subtasks and tags.
     */
    public function show(Todo $todo): View
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->load('category', 'subtasks', 'tags');

        return view('todos.show', compact('todo'));
    }

    /**
     * Show the edit form for a todo.
     */
    public function edit(Todo $todo): View
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->load('tags');
        $categories = auth()->user()->categories;

        return view('todos.edit', compact('todo', 'categories'));
    }

    /**
     * Update a todo.
     */
    public function update(UpdateTodoRequest $request, Todo $todo): RedirectResponse
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $isRecurring = $request->boolean('is_recurring');

        $todo->update([
            'title'              => $request->title,
            'description'        => $request->description,
            'category_id'        => $request->category_id,
            'due_date'           => $request->due_date,
            'priority'           => $request->priority,
            'is_recurring'       => $isRecurring,
            'recurrence_pattern' => $isRecurring ? $request->recurrence_pattern : null,
            'remind_me'          => $request->boolean('remind_me', true),
            // Reset reminder_sent_at if due_date changed so a new reminder can be sent
            'reminder_sent_at'   => null,
        ]);

        // Sync tags
        $todo->tags()->sync($this->resolveTagIds($request->tags));

        return redirect()->route('todos.index');
    }

    /**
     * Delete multiple todos at once.
     */
    public function bulkDelete(Request $request): RedirectResponse
    {
        $request->validate([
            'ids'   => ['required', 'array'],
            'ids.*' => ['integer', 'exists:todos,id'],
        ]);

        auth()->user()->todos()
            ->whereIn('id', $request->ids)
            ->delete();

        return redirect()->route('todos.index')
            ->with('success', count($request->ids) . ' ' . str('task')->plural(count($request->ids)) . ' deleted.');
    }

    /**
     * Delete a todo.
     */
    public function destroy(Todo $todo): RedirectResponse
    {
        if ($todo->user_id !== auth()->id()) {
            abort(403);
        }

        $todo->delete();

        return redirect()->route('todos.index');
    }

    /**
     * Parse a comma-separated tag string and return an array of tag IDs.
     * Creates tags that don't exist yet for this user.
     */
    private function resolveTagIds(?string $tagString): array
    {
        if (empty($tagString)) {
            return [];
        }

        // Split by comma, trim whitespace, remove empty values, lowercase
        $names = array_filter(
            array_map(fn($t) => mb_strtolower(trim($t)), explode(',', $tagString))
        );

        $ids = [];
        foreach ($names as $name) {
            // Find existing tag or create a new one for this user
            $tag = Tag::firstOrCreate(
                ['user_id' => auth()->id(), 'name' => $name]
            );
            $ids[] = $tag->id;
        }

        return $ids;
    }
}
