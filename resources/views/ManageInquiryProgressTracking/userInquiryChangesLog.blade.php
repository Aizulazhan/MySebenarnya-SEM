@extends('layouts.userlayout')

@php
    $title = 'User Inquiry Changes Log';
@endphp

@section('content')
<div class="container mt-4"> 
 <h1>Your Inquiry Changes History</h1>
 <table class="table">
  <thead>
    <tr class="table-dark">
      <th scope="col">Inquiry ID</th>
      <th scope="col">Inquiry Title</th>
      <th scope="col">Status</th>
      <th scope="col">Date</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    @forelse ($progressLogs as $progressLog)
    <tr>
      <td>{{ $progressLog->inquiry->inquiryID }}</td>
      <td>{{ $progressLog->inquiry->title }}</td>
      @if($progressLog->tempStatus == 'underReview')
          <td class="text-warning">Under Review</td>
      @elseif($progressLog->tempStatus == 'underInvestigate')
          <td class="text-warning">Under Investigation</td>
      @elseif($progressLog->tempStatus == 'true')
          <td class="text-success">Verified as True</td>
      @elseif($progressLog->tempStatus == 'fake')
          <td class="text-danger">Indentified as Fake</td>
      @elseif($progressLog->tempStatus == 'rejected')
          <td class="text-primary">Rejected (Reassignment)</td>
      @else
          <td class="text-secondary">Rejected (Lack of Info)</td>
      @endif
      <td>{{ $progressLog->updateAt->format('Y-m-d') }}</td>
      <td>{{ $progressLog->action }}</td>
    </tr>
    @empty 
    <tr> 
        <td colspan="6" class="text-center">No inquiries found.</td> 
    </tr> 
    @endforelse 
  </tbody>
 </table>
</div>
@endsection
