<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Settings</title>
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
                    <li><a href="{{ route('categories.index') }}"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg> Categories</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="active"><svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg> Settings</a></li>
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
                <h1>Profile Settings</h1>
            </header>

            <main class="content">

                @if(session('success'))
                    <div class="success-msg">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Profile Information --}}
                <div class="profile-card">
                    <h2>Profile Information</h2>
                    <form method="POST" action="{{ route('profile.update') }}" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="form-row">
                            <div class="form-group">
                                <label for="first_name">First name</label>
                                <input
                                    id="first_name"
                                    type="text"
                                    name="first_name"
                                    value="{{ old('first_name', $user->first_name) }}"
                                    required
                                    class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}"
                                    @if($errors->has('first_name')) aria-describedby="first-name-error" @endif
                                >
                                @error('first_name')
                                    <p id="first-name-error" class="error-msg" role="alert">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="last_name">Last name</label>
                                <input
                                    id="last_name"
                                    type="text"
                                    name="last_name"
                                    value="{{ old('last_name', $user->last_name) }}"
                                    required
                                    class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}"
                                    @if($errors->has('last_name')) aria-describedby="last-name-error" @endif
                                >
                                @error('last_name')
                                    <p id="last-name-error" class="error-msg" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email address</label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                                @if($errors->has('email')) aria-describedby="email-error" @endif
                            >
                            @error('email')
                                <p id="email-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary">Save Changes</button>
                    </form>
                </div>

                {{-- Change Password --}}
                <div class="profile-card">
                    <h2>Change Password</h2>
                    <form method="POST" action="{{ route('profile.password') }}" novalidate>
                        @csrf
                        @method('PATCH')

                        <div class="form-group">
                            <label for="current_password">Current password</label>
                            <input
                                id="current_password"
                                type="password"
                                name="current_password"
                                required
                                class="{{ $errors->has('current_password') ? 'is-invalid' : '' }}"
                                @if($errors->has('current_password')) aria-describedby="current-password-error" @endif
                            >
                            @error('current_password')
                                <p id="current-password-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="new_password">New password</label>
                            <input
                                id="new_password"
                                type="password"
                                name="new_password"
                                required
                                class="{{ $errors->has('new_password') ? 'is-invalid' : '' }}"
                                @if($errors->has('new_password')) aria-describedby="new-password-error" @endif
                            >
                            @error('new_password')
                                <p id="new-password-error" class="error-msg" role="alert">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="new_password_confirmation">Confirm new password</label>
                            <input
                                id="new_password_confirmation"
                                type="password"
                                name="new_password_confirmation"
                                required
                            >
                        </div>

                        <button type="submit" class="btn-primary">Update Password</button>
                    </form>
                </div>

            </main>
        </div>
    </div>

</body>
</html>
