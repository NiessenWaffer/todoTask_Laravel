<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <div class="app-layout">

        {{-- ── Sidebar (desktop only) ── --}}
        <aside class="sidebar">
            <div class="sidebar-logo">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                <span>TaskFlow</span>
            </div>
            <nav>
                <ul class="sidebar-nav">
                    <li>
                        <a href="{{ route('todos.index') }}" class="active">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                            My Tasks
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('categories.index') }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>
                            Categories
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('profile.edit') }}">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
                            Settings
                        </a>
                    </li>
                </ul>
            </nav>
            <div class="sidebar-footer">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-signout">
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Sign out
                    </button>
                </form>
                <div class="sidebar-user">
                    <div class="sidebar-avatar">{{ strtoupper(substr(auth()->user()->first_name, 0, 1)) }}</div>
                    <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                </div>
            </div>
        </aside>

        {{-- ── Main ── --}}
        <div class="main-wrapper">

            {{-- Topbar --}}
            <header class="topbar">
                <h1>My Tasks</h1>
                {{-- Desktop: Add Task button --}}
                <button class="btn-add-task" id="btn-add-task">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Add Task
                </button>
                {{-- Mobile: filter toggle --}}
                <button class="mob-filter-btn" id="mob-filter-btn" title="Filters">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="6" x2="20" y2="6"/><line x1="8" y1="12" x2="16" y2="12"/><line x1="11" y1="18" x2="13" y2="18"/></svg>
                    @if(request()->hasAny(['search','category','priority','tag']) || request('status','all') !== 'all')
                        <span class="mob-filter-dot"></span>
                    @endif
                </button>
            </header>

            <main class="content">

                @if(session('success'))
                    <div class="success-msg">{{ session('success') }}</div>
                @endif

                {{-- ── Toolbar: search + filters (desktop always visible, mobile collapsible) ── --}}
                <div class="toolbar" id="toolbar-panel">
                    <form method="GET" action="{{ route('todos.index') }}" class="toolbar-form" id="filter-form">

                        <div class="toolbar-search">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            <input type="text" name="search" placeholder="Search your tasks..." value="{{ request('search') }}" class="toolbar-search-input">
                        </div>

                        <div class="toolbar-filters">
                            <select name="status" class="filter-select" onchange="this.form.submit()">
                                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Status</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
                            </select>

                            <select name="category" class="filter-select" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            <select name="priority" class="filter-select" onchange="this.form.submit()">
                                <option value="">All Priorities</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                            </select>

                            @if($userTags->count() > 0)
                                <select name="tag" class="filter-select" onchange="this.form.submit()">
                                    <option value="">All Tags</option>
                                    @foreach($userTags as $tag)
                                        <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>
                                            {{ $tag->name }}
                                        </option>
                                    @endforeach
                                </select>
                            @endif

                            <button type="submit" class="toolbar-search-btn" title="Search">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            </button>

                            @if(request()->hasAny(['search', 'category', 'priority', 'tag']) || request('status') !== 'all')
                                <a href="{{ route('todos.index') }}" class="toolbar-clear-btn" title="Clear filters">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                </a>
                            @endif
                        </div>

                    </form>
                </div>

                {{-- ── Full add task form (desktop inline / mobile bottom sheet) ── --}}
                <div class="todo-form-card" id="add-task-form" style="display:none;">
                    <div class="form-card-header">
                        <span>New Task</span>
                        <button type="button" class="form-close-btn" id="form-close-btn">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                        </button>
                    </div>
                    <form method="POST" action="{{ route('todos.store') }}" novalidate>
                        @csrf
                        <div class="form-group">
                            <input type="text" name="title" placeholder="Task title" value="{{ old('title') }}" required autofocus
                                class="{{ $errors->has('title') ? 'is-invalid' : '' }}"
                                @if($errors->has('title')) aria-describedby="title-error" @endif>
                            @error('title')
                                <p id="title-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <textarea name="description" placeholder="Description (optional)" rows="2"
                                class="{{ $errors->has('description') ? 'is-invalid' : '' }}">{{ old('description') }}</textarea>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <select name="category_id" class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                                    <option value="">No category</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="date" name="due_date" value="{{ old('due_date') }}"
                                    class="{{ $errors->has('due_date') ? 'is-invalid' : '' }}">
                                @error('due_date')
                                    <p class="error-msg" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <select name="priority" class="{{ $errors->has('priority') ? 'is-invalid' : '' }}">
                                    <option value="">No priority</option>
                                    <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                    <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                    <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <input type="text" name="tags" placeholder="Tags: urgent, work" value="{{ old('tags') }}"
                                    class="{{ $errors->has('tags') ? 'is-invalid' : '' }}">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group recurrence-toggle">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_recurring" value="1" {{ old('is_recurring') ? 'checked' : '' }} id="is_recurring_create" onchange="toggleRecurrence(this, 'recurrence_create')">
                                    Recurring task
                                </label>
                            </div>
                            <div class="form-group" id="recurrence_create" style="{{ old('is_recurring') ? '' : 'display:none;' }}">
                                <select name="recurrence_pattern" class="{{ $errors->has('recurrence_pattern') ? 'is-invalid' : '' }}">
                                    <option value="">Select frequency</option>
                                    <option value="daily"   {{ old('recurrence_pattern') == 'daily'   ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly"  {{ old('recurrence_pattern') == 'weekly'  ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('recurrence_pattern') == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('recurrence_pattern')
                                    <p class="error-msg" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="remind_me" value="1" {{ old('remind_me', '1') ? 'checked' : '' }}>
                                    Email reminder 1 day before due date
                                </label>
                            </div>
                        </div>
                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Add Task</button>
                            <button type="button" class="btn-cancel" id="form-cancel-btn">Cancel</button>
                        </div>
                    </form>
                </div>

                {{-- ── Empty state ── --}}
                @if($todos->isEmpty())
                    <div class="empty-state">
                        @if(request()->hasAny(['search', 'category', 'priority', 'tag']) || request('status') !== 'all')
                            <p>No tasks match your filters.</p>
                        @else
                            <p>No tasks yet. Click <strong>+ Add Task</strong> to get started.</p>
                        @endif
                    </div>
                @else

                    {{-- ── DESKTOP: table with bulk select ── --}}
                    <form method="POST" action="{{ route('todos.bulk-delete') }}" id="bulk-form" class="desktop-only">
                        @csrf

                        <div class="bulk-bar" id="bulk-bar">
                            <span class="bulk-count" id="bulk-count">0 selected</span>
                            <button type="submit" class="btn-danger" onclick="return confirm('Delete selected tasks? This cannot be undone.')">
                                Delete Selected
                            </button>
                        </div>

                        <div class="todo-table-wrapper">
                            <table class="todo-table">
                                <thead>
                                    <tr>
                                        <th class="checkbox-col">
                                            <input type="checkbox" id="select-all" class="todo-checkbox" title="Select all">
                                        </th>
                                        <th class="sortable">
                                            <a href="{{ route('todos.index', array_merge(request()->except(['sort','order']), ['sort'=>'title','order'=>($sort==='title'&&$order==='asc')?'desc':'asc'])) }}">
                                                Task Title @if($sort==='title')<span class="sort-arrow">{{ $order==='asc'?'↑':'↓' }}</span>@endif
                                            </a>
                                        </th>
                                        <th>Category</th>
                                        <th class="sortable">
                                            <a href="{{ route('todos.index', array_merge(request()->except(['sort','order']), ['sort'=>'due_date','order'=>($sort==='due_date'&&$order==='asc')?'desc':'asc'])) }}">
                                                Due Date @if($sort==='due_date')<span class="sort-arrow">{{ $order==='asc'?'↑':'↓' }}</span>@endif
                                            </a>
                                        </th>
                                        <th class="sortable">
                                            <a href="{{ route('todos.index', array_merge(request()->except(['sort','order']), ['sort'=>'priority','order'=>($sort==='priority'&&$order==='asc')?'desc':'asc'])) }}">
                                                Priority @if($sort==='priority')<span class="sort-arrow">{{ $order==='asc'?'↑':'↓' }}</span>@endif
                                            </a>
                                        </th>
                                        <th>Tags</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todos as $todo)
                                        <tr class="{{ $todo->isCompleted() ? 'completed' : '' }}">
                                            <td class="todo-checkbox-cell">
                                                <input type="checkbox" name="ids[]" value="{{ $todo->id }}" class="todo-checkbox bulk-checkbox">
                                            </td>
                                            <td>
                                                <div class="todo-title-cell">
                                                    <form method="POST" action="{{ route('todos.toggle', $todo) }}" class="todo-checkbox-form">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="checkbox" {{ $todo->isCompleted() ? 'checked' : '' }} onchange="this.form.submit()" class="todo-checkbox" title="Toggle complete">
                                                    </form>
                                                    <div>
                                                        <a href="{{ route('todos.show', $todo) }}" class="todo-title-link">{{ $todo->title }}</a>
                                                        @if($todo->description)
                                                            <p class="todo-description">{{ Str::limit($todo->description, 80) }}</p>
                                                        @endif
                                                        @if($todo->subtasks->count())
                                                            <p class="subtask-progress-text">{{ $todo->completedSubtasksCount() }}/{{ $todo->subtasks->count() }} subtasks</p>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if($todo->category)
                                                    <span class="category-badge">{{ $todo->category->name }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($todo->due_date)
                                                    <span class="due-date">{{ $todo->due_date->format('M d') }}</span>
                                                    @if($todo->remind_me && !$todo->reminder_sent_at && !$todo->isCompleted())
                                                        <span class="reminder-icon" title="Email reminder scheduled">
                                                            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                                        </span>
                                                    @endif
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($todo->priority)
                                                    <span class="priority-badge priority-{{ $todo->priority }}">{{ ucfirst($todo->priority) }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($todo->tags->count())
                                                    <div class="tag-list">
                                                        @foreach($todo->tags as $tag)
                                                            <span class="tag-badge">{{ $tag->name }}</span>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                                @if($todo->is_recurring)
                                                    <span class="recurring-badge" title="Repeats {{ $todo->recurrence_pattern }}">↻ {{ ucfirst($todo->recurrence_pattern) }}</span>
                                                @endif
                                            </td>
                                            <td class="todo-actions-cell">
                                                <div class="todo-actions">
                                                    <a href="{{ route('todos.edit', $todo) }}" class="action-btn action-edit" title="Edit">
                                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                    </a>
                                                    <form method="POST" action="{{ route('todos.destroy', $todo) }}" class="todo-delete-form">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="action-btn action-delete" title="Delete" onclick="return confirm('Delete this task?')">
                                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </form>

                    {{-- ── MOBILE: card list ── --}}
                    <div class="mob-task-list mobile-only">
                        @foreach($todos as $todo)
                            <div class="mob-task-card {{ $todo->isCompleted() ? 'completed' : '' }}">

                                {{-- Checkbox + title --}}
                                <div class="mob-task-main">
                                    <form method="POST" action="{{ route('todos.toggle', $todo) }}" class="todo-checkbox-form" id="toggle-form-{{ $todo->id }}">
                                        @csrf
                                        @method('PATCH')
                                    </form>
                                    <button type="submit"
                                        form="toggle-form-{{ $todo->id }}"
                                        class="mob-check-btn {{ $todo->isCompleted() ? 'checked' : '' }}"
                                        title="Toggle complete">
                                        @if($todo->isCompleted())
                                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                                        @endif
                                    </button>

                                    <div class="mob-task-body">
                                        <a href="{{ route('todos.show', $todo) }}" class="mob-task-title">{{ $todo->title }}</a>

                                        {{-- Meta row --}}
                                        <div class="mob-task-meta">
                                            @if($todo->due_date)
                                                <span class="mob-meta-item">
                                                    <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                                    {{ $todo->due_date->format('M d') }}
                                                </span>
                                            @endif
                                            @if($todo->category)
                                                <span class="mob-meta-item">{{ $todo->category->name }}</span>
                                            @endif
                                            @if($todo->subtasks->count())
                                                <span class="mob-meta-item">{{ $todo->completedSubtasksCount() }}/{{ $todo->subtasks->count() }} subtasks</span>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Priority badge --}}
                                    @if($todo->priority)
                                        <span class="priority-badge priority-{{ $todo->priority }} mob-priority">{{ ucfirst($todo->priority) }}</span>
                                    @endif

                                    {{-- Three-dot menu --}}
                                    <div class="mob-menu-wrap">
                                        <button type="button" class="mob-menu-btn" onclick="toggleMobMenu(event, this)" title="Actions">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="12" cy="19" r="1"/></svg>
                                        </button>
                                        <div class="mob-menu-dropdown">
                                            <a href="{{ route('todos.edit', $todo) }}" class="mob-menu-item">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                Edit
                                            </a>
                                            <form method="POST" action="{{ route('todos.destroy', $todo) }}" id="destroy-form-{{ $todo->id }}">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                            <button type="submit"
                                                form="destroy-form-{{ $todo->id }}"
                                                class="mob-menu-item mob-menu-danger"
                                                onclick="return confirm('Delete this task?')">
                                                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                                                Delete
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                {{-- Tags row --}}
                                @if($todo->tags->count())
                                    <div class="mob-task-tags">
                                        @foreach($todo->tags as $tag)
                                            <span class="tag-badge">{{ $tag->name }}</span>
                                        @endforeach
                                        @if($todo->is_recurring)
                                            <span class="recurring-badge">↻ {{ ucfirst($todo->recurrence_pattern) }}</span>
                                        @endif
                                    </div>
                                @endif

                            </div>
                        @endforeach
                    </div>

                @endif {{-- end $todos->isEmpty() --}}

            </main>
        </div>{{-- end .main-wrapper --}}
    </div>{{-- end .app-layout --}}

    {{-- Mobile FAB --}}
    <button class="mob-fab" id="mob-fab" title="Add task">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    </button>

    <script>
        // ── Add task form toggle ──
        const btnAddTask     = document.getElementById('btn-add-task');
        const mobFab         = document.getElementById('mob-fab');
        const addTaskForm    = document.getElementById('add-task-form');
        const formCloseBtn   = document.getElementById('form-close-btn');
        const formCancelBtn  = document.getElementById('form-cancel-btn');

        function showForm() {
            addTaskForm.style.display = 'block';
            const titleInput = addTaskForm.querySelector('input[name="title"]');
            if (titleInput) titleInput.focus();
        }

        function hideForm() {
            addTaskForm.style.display = 'none';
        }

        if (btnAddTask)    btnAddTask.addEventListener('click', showForm);
        if (mobFab)        mobFab.addEventListener('click', showForm);
        if (formCloseBtn)  formCloseBtn.addEventListener('click', hideForm);
        if (formCancelBtn) formCancelBtn.addEventListener('click', hideForm);

        // Keep form open on validation errors
        @if($errors->any())
            if (addTaskForm) { addTaskForm.style.display = 'block'; }
        @endif

        // ── Bulk select (desktop) ──
        const selectAll  = document.getElementById('select-all');
        const bulkBar    = document.getElementById('bulk-bar');
        const bulkCount  = document.getElementById('bulk-count');
        const bulkForm   = document.getElementById('bulk-form');

        // Only wire up bulk select if the desktop form is in the DOM and visible
        if (bulkForm && selectAll) {
            const checkboxes = bulkForm.querySelectorAll('.bulk-checkbox');

            function updateBulkBar() {
                const checked = bulkForm.querySelectorAll('.bulk-checkbox:checked');
                const count   = checked.length;
                if (bulkBar)   bulkBar.classList.toggle('visible', count > 0);
                if (bulkCount) bulkCount.textContent = count + ' ' + (count === 1 ? 'task' : 'tasks') + ' selected';
                selectAll.checked       = count === checkboxes.length && count > 0;
                selectAll.indeterminate = count > 0 && count < checkboxes.length;
            }

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateBulkBar();
            });

            checkboxes.forEach(cb => cb.addEventListener('change', updateBulkBar));
        }

        // ── Recurrence toggle ──
        function toggleRecurrence(checkbox, targetId) {
            const target = document.getElementById(targetId);
            if (target) {
                target.style.display = checkbox.checked ? '' : 'none';
                if (!checkbox.checked) {
                    const select = target.querySelector('select');
                    if (select) select.value = '';
                }
            }
        }

        // ── Mobile filter panel toggle ──
        const mobFilterBtn   = document.getElementById('mob-filter-btn');
        const toolbarPanel   = document.getElementById('toolbar-panel');

        if (mobFilterBtn && toolbarPanel) {
            mobFilterBtn.addEventListener('click', function () {
                toolbarPanel.classList.toggle('mob-open');
            });
        }

        // ── Mobile three-dot menu ──
        function toggleMobMenu(e, btn) {
            e.stopPropagation(); // prevent document click from immediately closing the menu
            const wrap   = btn.closest('.mob-menu-wrap');
            const isOpen = wrap.classList.contains('open');
            document.querySelectorAll('.mob-menu-wrap.open').forEach(w => w.classList.remove('open'));
            if (!isOpen) wrap.classList.add('open');
        }

        // Close menus when tapping outside
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.mob-menu-wrap')) {
                document.querySelectorAll('.mob-menu-wrap.open').forEach(w => w.classList.remove('open'));
            }
        });
    </script>

</body>
</html>
