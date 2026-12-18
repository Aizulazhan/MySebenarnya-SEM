@extends('layouts.adminlayout')

@php
    $title = 'Agency Registration';
@endphp

@section('content')
<style>
    body {
        background-color: white;
        font-family: Arial, sans-serif;
    }
    .register-container {
        margin: 40px auto;
        max-width: 800px;
        background-color: #ddd;
        padding-top: 10px;
        padding-left: 40px;
        padding-right: 40px;
        padding-bottom: 10px;
        border-radius: 30px;
        border: 1px solid #888;
    }
    .register-container label {
        font-weight: bold;
        font-size: 1.2rem;
        margin-top: 2px;
        display: block;
    }
    .register-container input[type="text"],
    .register-container input[type="password"],
    .register-container input[type="email"] {
        width: 100%;
        padding: 10px 15px;
        margin-top: 8px;
        margin-bottom: 8px;
        border-radius: 20px;
        border: 1px solid #aaa;
        background-color: #f7f9ed;
    }
    .register-container .btn-register {
        background: linear-gradient(to right, #4b0082, #8a2be2);
        border: none;
        color: white;
        padding: 12px 0;
        margin-top: 35px;
        border-radius: 25px;
        font-weight: bold;
        font-size: 1rem;
        transition: background 0.3s, transform 0.2s ease-in-out;
    }
    .register-container .btn-register:hover {
        background: linear-gradient(to right, #4b0082, #8a2be2);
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
        margin-top: 10px;
        flex: 1;
    }
    /* Stack columns vertically on smaller screens */
    @media (max-width: 768px) {
        .flex-container {
            flex-direction: column;
        }
    }
</style>

<!-- Updated container using the same styling -->
<div class="register-container">
    <form method="POST" action="{{ route('register.agency.submit') }}">
        @csrf
        <div class="flex-container">
            <!-- Left Column: First 4 fields -->
            <div class="left-column">
                <div>
                    <label for="username">Username <span class="required">*</span></label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required>
                    @error('username')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="agencyType">Agency Type <span class="required">*</span></label>
                    <input id="agencyType" type="text" name="agencyType" value="{{ old('agencyType') }}" required>
                    @error('agencyType')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="email">Email <span class="required">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="phoneNum">Phone Number <span class="required">*</span></label>
                    <input id="phoneNum" type="text" name="phoneNum" value="{{ old('phoneNum') }}" required>
                    @error('phoneNum')<div class="error-message">{{ $message }}</div>@enderror
                </div>
            </div>
            <!-- Right Column: Next 4 fields -->
            <div class="right-column">
                <div>
                    <label for="address">Address <span class="required">*</span></label>
                    <input id="address" type="text" name="address" value="{{ old('address') }}" required>
                    @error('address')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="jurisdiction">Jurisdiction <span class="required">*</span></label>
                    <input id="jurisdiction" type="text" name="jurisdiction" value="{{ old('jurisdiction') }}" required>
                    @error('jurisdiction')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div class="password-wrapper">
                    <label for="password">Password <span class="required">*</span></label>
                    <input id="password" type="password" name="password" required>
                    @error('password')<div class="error-message">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label for="password_confirmation">Confirm Password <span class="required">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required>
                </div>
            </div>
        </div>
        <!-- Centered REGISTER NOW button below the columns -->
        <div style="text-align: center;">
            <button type="submit" class="btn-register" style="padding:10px; margin-top:15px; margin-bottom: 20px; width: 300px;">REGISTER NOW</button>
        </div>
    </form>
</div>
@endsection
