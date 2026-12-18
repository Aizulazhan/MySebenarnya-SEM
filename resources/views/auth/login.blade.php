@extends('layouts.app')

@section('title', 'Login')

@section('content')

<style>
    body {
        background-color: white;
        font-family: Arial, sans-serif;
    }
    .login-container {
        margin: 60px auto;
        max-width: 450px;
        background-color: #ddd;
        padding: 40px;
        border-radius: 30px;
        border: 1px solid #888;
    }
    .login-container label {
        font-weight: bold;
        font-size: 1.2rem;
        margin-top: 3px;
    }
    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 10px 15px;
        margin-top: 10px;
        margin-bottom: 10px;
        border-radius: 20px;
        border: 1px solid #aaa;
        background-color: #f7f9ed;
    }
    .login-container .btn-login {
        background: linear-gradient(to right, #b28562, #f8a65d);
        border: none;
        color: white;
        padding: 12px 0;
        margin-top: 35px;
        border-radius: 25px;
        width: 100%;
        font-weight: bold;
        font-size: 1rem;
        transition: background 0.3s, transform 0.2s ease-in-out;
    }
    .login-container .btn-login:hover {
        background: linear-gradient(to right, #9e6e4d, #e28a42);
        transform: scale(1.03);
        cursor: pointer;
    }
    .login-container .link {
        display: block;
        text-align: center;
        margin-top: 0px;
        color: #3d7d8e;
        font-weight: bold;
        text-decoration: none;
    }
    .login-container .register {
        text-align: center;
        margin-top: 20px;
    }
    .login-container .register a {
        font-weight: bold;
        color: #3d7d8e;
        text-decoration: none;
    }
    .required {
        color: red;
    }
    .password-wrapper {
        position: relative;
    }
    .password-wrapper input {
        padding-right: 40px;
    }
    .password-wrapper .toggle-password {
        position: absolute;
        right: 15px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
    }
    .password-wrapper svg {
        fill: #333;
    }
    .error-message {
        color: red;
        font-weight: bold;
        margin-bottom: 10px;
        text-align: center;
    }
</style>

<div class="login-container">
    <form method="POST" action="{{ route('login.submit') }}" aria-label="Login Form">
        @csrf

        @if($errors->has('login_error'))
            <div class="error-message" role="alert">{{ $errors->first('login_error') }}</div>
        @endif

        <label for="username">Username <span class="required">*</span></label>
        <input id="username" type="text" name="username" value="{{ old('username') }}" required>        
        @error('username')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <label for="password">Password <span class="required">*</span></label>
        <div class="password-wrapper">
            <input id="password" type="password" name="password" required aria-required="true">
            <span class="toggle-password" onclick="togglePassword()" role="button" tabindex="0"
                aria-label="Toggle password visibility" onkeypress="if(event.key==='Enter'){ togglePassword(); }">
                <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 576 512">
                    <path d="M572.52 241.4C518.91 135.49 407.8 64 288 64S57.09 135.49 3.48 241.4a48.2 48.2 0 0 0 0 29.2C57.09 376.51 168.2 448 288 448s230.91-71.49 284.52-177.4a48.2 48.2 0 0 0 0-29.2zM288 400c-88.22 0-160-71.78-160-160s71.78-160 160-160 160 71.78 160 160-71.78 160-160 160zm0-256a96 96 0 1 0 96 96 96.11 96.11 0 0 0-96-96z"/>
                </svg>
            </span>
        </div>
        @error('password')
            <div class="error-message">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn-login">LOGIN</button>

        <div class="register">
            Don’t have public user account yet?<p>
            <a href="{{ route('register.user.form') }}">Register an Account</a>
        </div>
    </form>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');
        passwordInput.type = passwordInput.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection
