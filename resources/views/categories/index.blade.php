<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categories</title>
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
                    <li><a href="{{ route('todos.index') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg> My Tasks</a></li>
                    <li><a href="{{ route('categories.index') }}" class="active"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg> Categories</a></li>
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
                <h1>Categories</h1>
            </header>

            <main class="content">

                @if(session('success'))
                    <div class="success-msg">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Add/Edit category form --}}
                <div class="todo-form-card">
                    <form method="POST" action="{{ isset($editingCategory) ? route('categories.update', $editingCategory) : route('categories.store') }}" novalidate>
                        @csrf
                        @if(isset($editingCategory))
                            @method('PATCH')
                        @endif

                        <div class="form-group">
                            <input
                                type="text"
                                name="name"
                                placeholder="Category name"
                                value="{{ old('name', $editingCategory->name ?? '') }}"
                                required
                                autofocus
                                class="{{ $errors->has('name') ? 'is-invalid' : '' }}"
                                @if($errors->has('name')) aria-describedby="name-error" @endif
                            >
                            @error('name')
                                <p id="name-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary">
                            {{ isset($editingCategory) ? 'Update Category' : 'Add Category' }}
                        </button>

                        @if(isset($editingCategory))
                            <a href="{{ route('categories.index') }}" class="btn-cancel" style="margin-top: 8px; display: inline-block;">Cancel</a>
                        @endif
                    </form>
                </div>

                {{-- Categories list --}}
                @if($categories->isEmpty())
                    <div class="empty-state">
                        <p>No categories yet. Add one above to get started.</p>
                    </div>
                @else
                    <div class="todo-table-wrapper">
                        <table class="todo-table">
                            <thead>
                                <tr>
                                    <th>Category Name</th>
                                    <th>Todos</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($categories as $category)
                                    <tr>
                                        <td>
                                            <span class="todo-title">{{ $category->name }}</span>
                                        </td>
                                        <td>
                                            <span style="color: #666;">{{ $category->todos_count }} {{ $category->todos_count === 1 ? 'todo' : 'todos' }}</span>
                                        </td>
                                        <td class="todo-actions-cell">
                                            <div class="todo-actions">
                                                <a href="{{ route('categories.edit', $category) }}" class="todo-edit-link">Edit</a>
                                                <form method="POST" action="{{ route('categories.destroy', $category) }}" class="todo-delete-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="todo-delete-btn" onclick="return confirm('Delete this category? Todos in this category will not be deleted.')">Delete</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </main>
        </div>
    </div>

</body>
</html>
