@extends('layouts.userlayout')

@php
    $title = 'User Inquiry Log';
@endphp

@section('content')
<div class="container mt-4"> 
 <h1>Your Submitted Inquiry</h1>
 <table class="table">
  <thead>
    <tr class="table-dark">
      <th scope="col">#</th>
      <th scope="col">Inquiry ID</th>
      <th scope="col">Inquiry Title</th>
      <th scope="col">Submitted Date</th>
      <th scope="col">Status</th>
    </tr>
  </thead>
  <tbody>    
    @forelse ($inquiries as $inquiry) 
    <tr>
      <th scope="row">{{ $loop->iteration }}</th>
      <td>{{ $inquiry->inquiryID }}</td>
      <td>{{ $inquiry->title }}</td>
      <td>{{ $inquiry->created_at->format('Y-m-d') }}</td>
      @if($inquiry->inquiryStatus == 'underReview')
          <td class="text-warning">Under Review</td>
      @elseif($inquiry->inquiryStatus == 'underInvestigate')
          <td class="text-warning">Under Investigation</td>
      @elseif($inquiry->inquiryStatus == 'true')
          <td class="text-success">Verified as True</td>
      @elseif($inquiry->inquiryStatus == 'fake')
          <td class="text-danger">Indentified as Fake</td>
      @elseif($inquiry->inquiryStatus == 'rejected')
          <td class="text-primary">Rejected (Reassignment)</td>
      @else
          <td class="text-secondary">Rejected (Lack of Info)</td>
      @endif
    </tr>
    @empty 
    <tr> 
        <td colspan="5" class="text-center">No inquiries found.</td> 
    </tr> 
    @endforelse 
  </tbody>
 </table>
</div>
@endsection