@extends('layouts.userlayout')

@php
    $title = 'User Notification';
@endphp

@section('content')
<div class="container mt-4"> 
  <table class="table table-bordered"> 
    <thead> 
      <tr> 
        <th>Inquiry ID</th> 
        <th>Message</th> 
        <th>Received At</th> 
      </tr> 
    </thead> 
    <tbody> 
      @forelse ($notifications as $note) 
      <tr> 
        <td>{{ $note->assignment->inquiry->inquiryID ?? 'N/A' }}</td> 
        <td>{{ $note->message }}</td> 
        <td>{{ $note->created_at->format('d M Y, h:i A') }}</td> 
      </tr> 
      @empty 
      <tr> 
        <td colspan="5">No notifications yet.</td> 
      </tr> @endforelse 
    </tbody> 
  </table>
</div>
@endsection