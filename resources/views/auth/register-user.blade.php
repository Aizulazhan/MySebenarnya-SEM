@extends('layouts.app')

@php
    $title = 'Public User Registration';
@endphp

@section('content')
<style>
    body {
        background-color: white;
        font-family: Arial, sans-serif;
    }
    .register-container {
        margin: 60px auto;
        max-width: 900px;
        background-color: #ddd;
        padding: 40px;
        border-radius: 30px;
        border: 1px solid #888;
    }
    .register-container label {
        font-weight: bold;
        font-size: 1.2rem;
        margin-top: 3px;
        display: block;
    }
    .register-container input[type="text"],
    .register-container input[type="password"],
    .register-container input[type="email"] {
        width: 100%;
        padding: 10px 15px;
        margin-top: 10px;
        margin-bottom: 10px;
        border-radius: 20px;
        border: 1px solid #aaa;
        background-color: #f7f9ed;
    }
    .register-container .btn-register {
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
    .register-container .btn-register:hover {
        background: linear-gradient(to right, #9e6e4d, #e28a42);
        transform: scale(1.03);
        cursor: pointer;
    }
    .register-container .link {
        display: block;
        text-align: center;
        margin-top: 0px;
        color: #3d7d8e;
        font-weight: bold;
        text-decoration: none;
    }
    .register-container .register {
        text-align: center;
        margin-top: 20px;
    }
    .register-container .register a {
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
    .flex-container {
        display: flex;
        gap: 30px;
    }
    .left-column, .right-column {
        flex: 1;
    }
    /* Stack columns vertically on smaller screens */
    @media (max-width: 768px) {
        .flex-container {
            flex-direction: column;
        }
    }
</style>

<div class="register-container">
    <form method="POST" action="{{ route('register.user.submit') }}">
        @csrf
        <div class="flex-container">
            <!-- Left Column: Username, Phone Number, Email -->
            <div class="left-column">
                <div>
                    <label for="username">Username <span class="required">*</span></label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required>
                    @error('username')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="phone_number">Phone Number <span class="required">*</span></label>
                    <input id="phone_number" type="text" name="phone_number" value="{{ old('phone_number') }}" required>
                    @error('phone_number')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="email">Email <span class="required">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <!-- Right Column: Password, Confirm Password, and Button -->
            <div class="right-column">
                <div class="password-wrapper">
                    <label for="password">Password <span class="required">*</span></label>
                    <input id="password" type="password" name="password" required>
                    @error('password')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div><br>
                <button type="submit" class="btn-register" style="width:100%; padding:10px; margin-top:15px;">REGISTER NOW</button>
                <p class="register">Already registered public user account? <a href="{{ route('login') }}">Log in</a></p>
            </div>
        </div>
    </form>
</div>

<script>
    function togglePassword(fieldId) {
        var inputField = document.getElementById(fieldId);
        if (inputField.type === "password") {
            inputField.type = "text";
        } else {
            inputField.type = "password";
        }
    }
</script>
@endsection
