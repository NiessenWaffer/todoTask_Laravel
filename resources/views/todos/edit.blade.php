<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Todo</title>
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
                <h1>Edit Todo</h1>
                <div class="topbar-actions">
                    <a href="{{ route('todos.index') }}" class="btn-outline">← Back</a>
                </div>
            </header>

            <main class="content">

                <div class="todo-form-card">
                    <form method="POST" action="{{ route('todos.update', $todo) }}" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label for="title">Task title</label>
                            <input
                                id="title"
                                type="text"
                                name="title"
                                value="{{ old('title', $todo->title) }}"
                                required
                                autofocus
                                class="{{ $errors->has('title') ? 'is-invalid' : '' }}"
                                @if($errors->has('title')) aria-describedby="title-error" @endif
                            >
                            @error('title')
                                <p id="title-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                placeholder="Add details, notes, or links (optional)"
                                class="{{ $errors->has('description') ? 'is-invalid' : '' }}"
                                @if($errors->has('description')) aria-describedby="description-error" @endif
                            >{{ old('description', $todo->description) }}</textarea>
                            @error('description')
                                <p id="description-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="category_id">Category</label>
                            <select id="category_id" name="category_id" class="{{ $errors->has('category_id') ? 'is-invalid' : '' }}">
                                <option value="">No category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $todo->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="due_date">Due date</label>
                            <input
                                id="due_date"
                                type="date"
                                name="due_date"
                                value="{{ old('due_date', $todo->due_date?->format('Y-m-d')) }}"
                                class="{{ $errors->has('due_date') ? 'is-invalid' : '' }}"
                            >
                            @error('due_date')
                                <p class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="priority">Priority</label>
                            <select id="priority" name="priority" class="{{ $errors->has('priority') ? 'is-invalid' : '' }}">
                                <option value="">No priority</option>
                                <option value="low" {{ old('priority', $todo->priority) == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ old('priority', $todo->priority) == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ old('priority', $todo->priority) == 'high' ? 'selected' : '' }}>High</option>
                            </select>
                            @error('priority')
                                <p class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tags">Tags</label>
                            <input
                                id="tags"
                                type="text"
                                name="tags"
                                placeholder="urgent, client-work (comma separated)"
                                value="{{ old('tags', $todo->tags->pluck('name')->implode(', ')) }}"
                                class="{{ $errors->has('tags') ? 'is-invalid' : '' }}"
                            >
                            @error('tags')
                                <p class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Recurrence --}}
                        <div class="form-row">
                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_recurring" value="1"
                                        {{ old('is_recurring', $todo->is_recurring) ? 'checked' : '' }}
                                        id="is_recurring_edit"
                                        onchange="toggleRecurrence(this, 'recurrence_edit')">
                                    Recurring task
                                </label>
                            </div>
                            <div class="form-group" id="recurrence_edit" style="{{ old('is_recurring', $todo->is_recurring) ? '' : 'display:none;' }}">
                                <label for="recurrence_pattern">Frequency</label>
                                <select id="recurrence_pattern" name="recurrence_pattern" class="{{ $errors->has('recurrence_pattern') ? 'is-invalid' : '' }}">
                                    <option value="">Select frequency</option>
                                    <option value="daily"   {{ old('recurrence_pattern', $todo->recurrence_pattern) == 'daily'   ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly"  {{ old('recurrence_pattern', $todo->recurrence_pattern) == 'weekly'  ? 'selected' : '' }}>Weekly</option>
                                    <option value="monthly" {{ old('recurrence_pattern', $todo->recurrence_pattern) == 'monthly' ? 'selected' : '' }}>Monthly</option>
                                </select>
                                @error('recurrence_pattern')
                                    <p class="error-msg" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Email reminder --}}
                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="remind_me" value="1"
                                    {{ old('remind_me', $todo->remind_me) ? 'checked' : '' }}>
                                Email reminder 1 day before due date
                            </label>
                            @if($todo->reminder_sent_at)
                                <p class="reminder-sent-note">
                                    ✓ Reminder sent {{ $todo->reminder_sent_at->diffForHumans() }}
                                </p>
                            @endif
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-primary">Save Changes</button>
                            <a href="{{ route('todos.index') }}" class="btn-cancel">Cancel</a>
                        </div>
                    </form>
                </div>

            </main>
        </div>
    </div>

    <script>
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
    </script>

</body>
</html>
