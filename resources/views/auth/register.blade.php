<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">

    <div class="auth-card">
        <h1>Create an account</h1>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="first_name">First name</label>
                    <input
                        id="first_name"
                        type="text"
                        name="first_name"
                        value="{{ old('first_name') }}"
                        required
                        autocomplete="given-name"
                        autofocus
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
                        value="{{ old('last_name') }}"
                        required
                        autocomplete="family-name"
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
                    value="{{ old('email') }}"
                    required
                    autocomplete="email"
                    class="{{ $errors->has('email') ? 'is-invalid' : '' }}"
                    @if($errors->has('email')) aria-describedby="email-error" @endif
                >
                @error('email')
                    <p id="email-error" class="error-msg" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    required
                    autocomplete="new-password"
                    class="{{ $errors->has('password') ? 'is-invalid' : '' }}"
                    @if($errors->has('password')) aria-describedby="password-error" @endif
                >
                @error('password')
                    <p id="password-error" class="error-msg" role="alert">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm password</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    required
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="btn-primary">Create account</button>
        </form>

        <p class="auth-footer">
            Already have an account? <a href="{{ route('login') }}">Sign in</a>
        </p>
    </div>

</body>
</html>
