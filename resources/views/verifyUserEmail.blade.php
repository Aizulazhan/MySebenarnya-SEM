@extends('layouts.app')

@section('title', 'Verify Your Email')

@section('content')
<div class="container" style="max-width:600px; margin:50px auto; text-align:center;">
    <h1>Verify Your Email Address</h1>
    <p>Thank you for registering, {{ auth()->user()->username }}.</p>
    <p>Click the button below to automatically send your verification email.</p>
    @if(auth()->check())
        <form action="{{ route('notify.user') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary" style="padding:10px 20px; margin-top:20px;">
                Send Verification Email
            </button>
        </form>
    @else
        <p>Error: You must be logged in to send a verification email.</p>
    @endif

    {{-- Optionally, display a status message --}}
    @if (session('status'))
        <div class="alert alert-success" style="margin-top:20px;">
            {{ session('status') }}
        </div>
    @endif
</div>
@endsection
