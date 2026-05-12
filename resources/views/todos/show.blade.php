<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $todo->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-layout">
        {{-- Sidebar --}}
        <aside class="sidebar">
            <div class="sidebar-logo">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>TaskFlow</span>
            </div>
            <nav>
                <ul class="sidebar-nav">
                    <li><a href="{{ route('todos.index') }}" class="active"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg> My Tasks</a></li>
                    <li><a href="{{ route('categories.index') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg> Categories</a></li>
                    <li><a href="{{ route('profile.edit') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg> Settings</a></li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-signout"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg> Sign out</button>
                </form>
                <div class="sidebar-user">
                    <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}</div>
                    <span>{{ auth()->user()->first_name }}</span>
                </div>
            </div>
        </aside>

        {{-- Main content --}}
        <div class="main-wrapper">
            <header class="topbar">
                <h1>Task Detail</h1>
                <div class="topbar-actions">
                    <a href="{{ route('todos.index') }}" class="btn-outline">← Back</a>
                </div>
            </header>

            <main class="content">

                {{-- Todo detail card --}}
                <div class="todo-form-card">

                    {{-- Header row: title + actions --}}
                    <div class="show-header">
                        <div class="show-title-row">
                            {{-- Toggle completion --}}
                            <form method="POST" action="{{ route('todos.toggle', $todo) }}" class="todo-checkbox-form">
                                @csrf
                                @method('PATCH')
                                <input
                                    type="checkbox"
                                    {{ $todo->isCompleted() ? 'checked' : '' }}
                                    onchange="this.form.submit()"
                                    class="todo-checkbox"
                                    title="Mark as {{ $todo->isCompleted() ? 'active' : 'complete' }}"
                                >
                            </form>
                            <h2 class="show-title {{ $todo->isCompleted() ? 'completed-text' : '' }}">
                                {{ $todo->title }}
                            </h2>
                        </div>
                        <a href="{{ route('todos.edit', $todo) }}" class="todo-edit-link">Edit</a>
                    </div>

                    {{-- Meta: category, due date, priority, tags --}}
                    <div class="show-meta">
                        @if($todo->category)
                            <span class="category-badge">{{ $todo->category->name }}</span>
                        @endif
                        @if($todo->priority)
                            <span class="priority-badge priority-{{ $todo->priority }}">{{ ucfirst($todo->priority) }}</span>
                        @endif
                        @if($todo->due_date)
                            <span class="due-date">Due: {{ $todo->due_date->format('M d, Y') }}</span>
                        @endif
                        @foreach($todo->tags as $tag)
                            <span class="tag-badge">{{ $tag->name }}</span>
                        @endforeach
                        @if($todo->remind_me && $todo->due_date && !$todo->isCompleted())
                            @if($todo->reminder_sent_at)
                                <span class="reminder-badge reminder-sent" title="Reminder sent {{ $todo->reminder_sent_at->diffForHumans() }}">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                    Reminder sent
                                </span>
                            @else
                                <span class="reminder-badge reminder-pending" title="Reminder will be sent 1 day before due date">
                                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                    Reminder on
                                </span>
                            @endif
                        @endif
                    </div>

                    {{-- Description --}}
                    @if($todo->description)
                        <p class="show-description">{{ $todo->description }}</p>
                    @endif

                </div>

                {{-- Subtasks section --}}
                <div class="todo-form-card">

                    {{-- Subtask header + progress --}}
                    <div class="subtask-header">
                        <h3 class="subtask-title">Subtasks</h3>
                        @if($todo->subtasks->count() > 0)
                            <span class="subtask-count">
                                {{ $todo->completedSubtasksCount() }} / {{ $todo->subtasks->count() }} done
                            </span>
                        @endif
                    </div>

                    {{-- Progress bar --}}
                    @if($todo->subtasks->count() > 0)
                        @php
                            $percent = round(($todo->completedSubtasksCount() / $todo->subtasks->count()) * 100);
                        @endphp
                        <div class="progress-bar-track">
                            <div class="progress-bar-fill" style="width: {{ $percent }}%"></div>
                        </div>
                    @endif

                    {{-- Subtask list --}}
                    @if($todo->subtasks->count() > 0)
                        <ul class="subtask-list">
                            @foreach($todo->subtasks as $subtask)
                                <li class="subtask-item {{ $subtask->isCompleted() ? 'completed' : '' }}">
                                    {{-- Toggle subtask --}}
                                    <form method="POST" action="{{ route('subtasks.toggle', [$todo, $subtask]) }}" class="todo-checkbox-form">
                                        @csrf
                                        @method('PATCH')
                                        <input
                                            type="checkbox"
                                            {{ $subtask->isCompleted() ? 'checked' : '' }}
                                            onchange="this.form.submit()"
                                            class="todo-checkbox"
                                        >
                                    </form>
                                    <span class="subtask-text">{{ $subtask->title }}</span>
                                    {{-- Delete subtask --}}
                                    <form method="POST" action="{{ route('subtasks.destroy', [$todo, $subtask]) }}" class="todo-delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="subtask-delete-btn" onclick="return confirm('Delete this subtask?')">✕</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="subtask-empty">No subtasks yet. Add one below.</p>
                    @endif

                    {{-- Add subtask form --}}
                    <form method="POST" action="{{ route('subtasks.store', $todo) }}" class="subtask-form" novalidate>
                        @csrf
                        <div class="form-group">
                            <input
                                type="text"
                                name="title"
                                placeholder="Add a subtask..."
                                value="{{ old('title') }}"
                                required
                                autofocus
                                class="{{ $errors->has('title') ? 'is-invalid' : '' }}"
                                @if($errors->has('title')) aria-describedby="subtask-title-error" @endif
                            >
                            @error('title')
                                <p id="subtask-title-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <button type="submit" class="btn-primary">Add Subtask</button>
                    </form>

                </div>

            </main>
        </div>
    </div>

</body>
</html>
