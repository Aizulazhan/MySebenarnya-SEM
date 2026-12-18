@extends('layouts.adminlayout')

@php
    $title = 'MySebenarnya';
@endphp

@section('content')
<style>
    body {
        background-color: #f4f7f9;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    /* Custom Card Styling */
    .card-custom {
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .card-header-custom {
        background: linear-gradient(to right, #4b0082, #8a2be2);
        color: #fff;
        padding: 10px;
        padding-bottom: 10px;
        text-align: center;
    }
    .card-header-custom h4 {
        margin: 0;
        font-size: 1.5rem;
    }
    .card-body-custom {
        background-color: #fff;
        padding: 10px 30px;
    }
    .form-label {
        font-weight: 600;
        font-size: 1rem;
    }
    .form-control {
        border-radius: 10px;
        border: 1px solid #ced4da;
        padding: .75rem 1rem;
    }
    .btn-gradient {
        width: 100px;
        background-color: #0047AB;
        border: none;
        color: #fff;
        margin-bottom: 10px;
        border-radius: 25px;
        padding: 10px 20px;
        font-weight: bold;
    }
    .btn-gradient:hover {
        background-color: #1434A4;
        color: white;
    }
    .btn-danger {
        width: 100px;
        border-radius: 25px;
        margin-bottom: 10px;
    }
    .btn-danger:hover {
        background-color: #D22B2B;
        color: white;
    }
    .alert {
        width: 300px;
        padding: 3px;
        margin-bottom: 0px;
        border-radius: 10px;
        font-weight: bold;
        font-size: .95rem;
    }
    /* Profile photo styling */
    .profile-photo {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #8a2be2;
    }
    /* Container for the profile photo and camera icon */
    .photo-icon-container {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 15px;
    }
    .camera-icon {
        cursor: pointer;
        font-size: 24px;
        color: #0047AB;
    }
</style>

<div class="container my-5" style="max-width: 450px;">
    <div class="card card-custom shadow-sm">
        <div class="card-header card-header-custom">
            <h4 class="mb-0">Your Profile</h4>
            @if (session('status'))
                <div class="alert alert-success mt-2 text-center mx-auto" style="width: 300px;">
                    {{ session('status') }}
                </div>
            @endif
        </div>
        <div class="card-body card-body-custom">
            <form action="{{ route('update.admin.profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <!-- Top section: profile photo with camera icon -->
                <div class="photo-icon-container">
                    @if(auth('admin')->user()->profile_photo)
                        <img src="{{ asset(auth('admin')->user()->profile_photo) }}?v={{ time() }}" alt="Profile Photo" class="profile-photo">
                    @else
                        <img src="{{ asset('default-profile.png') }}?v={{ time() }}" alt="Default Profile Photo" class="profile-photo">
                    @endif
                    <!-- Label triggers the hidden file input; using a Font Awesome camera icon -->
                    <label for="profile_photo" class="camera-icon">
                        <i class="fa fa-camera"></i>
                    </label>
                    <input type="file" id="profile_photo" name="profile_photo" style="display: none;">
                </div>
                <!-- End photo upload section -->
                <div class="mb-3">
                    <label for="username" class="form-label">Username :</label>
                    <input type="text" id="username" name="username" class="form-control" 
                           value="{{ auth('admin')->user()->username }}">
                </div>
                <div class="mb-3">
                    <label for="phoneNum" class="form-label">Phone Number :</label>
                    <input type="text" id="phoneNum" name="phoneNum" class="form-control" 
                           value="{{ auth('admin')->user()->phoneNum }}">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password :</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="********">
                </div>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="submit" class="btn btn-gradient" style="font-weight: bold; padding-top: 8px;">Update</button>
                    <a href="{{ route('delete.admin.profile') }}" class="btn btn-danger" style="font-weight: bold; padding-top: 8px;"
                       onclick="return confirm('Are you sure you want to delete your profile? This action cannot be undone.');">
                        Delete
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
