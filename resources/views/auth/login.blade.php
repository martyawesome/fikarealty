<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/forms.css') }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="icon" href="{{ asset('img/fika-logo.png') }}">
</head>
<body>

<div class="login-card">
    
    <!-- Centered Logo -->
    <div class="logo-container">
        <img src="{{ asset('img/fika-logo.png') }}" alt="Logo">
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Field -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password Field -->
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <!-- Remember Me & Forgot Password Row -->
        <div class="remember-row">
            <div class="remember-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0;">Remember me</label>
            </div>
            
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" style="color: #2563eb; text-decoration: none;">Forgot?</a>
            @endif
        </div>

        <!-- Submit Button -->
        <button type="submit" class="cta-button btn-yellow-outline" style="display: block;">Sign In</button>
    </form>
</div>

</body>
</html>