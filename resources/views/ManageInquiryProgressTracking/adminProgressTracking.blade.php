@extends('layouts.adminlayout')

@php
    $title = 'Admin Progress Tracking';
@endphp

@section('content')
<div class="container mt-4"> 
 <h1>Inquiry Progress Tracking</h1>
 <table class="table">
  <thead>
    <tr class="table-dark">
      <th scope="col">Inquiry ID</th>
      <th scope="col">Inquiry Title</th>
      <th scope="col">Agency</th>
      <th scope="col">Assigned Date</th>
      <th scope="col">Status</th>
      <th scope="col">Progress report</th>
    </tr>
  </thead>
  <tbody>    
    @forelse ($assignments as $assignment) 
    <tr>
      <td>{{ $assignment->inquiry->inquiryID }}</td>
      <td>{{ $assignment->inquiry->title }}</td>
      <td>{{ $assignment->agency->agencyType ?? 'N/A' }}</td>
      <td>{{ $assignment->assignDate->format('Y-m-d') }}</td>
      @if($assignment->inquiry->inquiryStatus == 'underReview')
          <td class="text-warning">Under Review</td>
      @elseif($assignment->inquiry->inquiryStatus == 'underInvestigate')
          <td class="text-warning">Under Investigation</td>
      @elseif($assignment->inquiry->inquiryStatus == 'true')
          <td class="text-success">Verified as True</td>
      @elseif($assignment->inquiry->inquiryStatus == 'fake')
          <td class="text-danger">Indentified as Fake</td>
      @elseif($assignment->inquiry->inquiryStatus == 'rejected')
          <td class="text-primary">Rejected (Reassignment)</td>
      @else
          <td class="text-secondary">Rejected (Lack of Info)</td>
      @endif
      <td>
        @php
            $progressNotes = $assignment->notifications->where('receiverType', 'admin');
        @endphp

        @if($progressNotes->isNotEmpty()) 
            <ul> 
                @foreach($progressNotes as $note) 
                    <li>{{ $note->message }}</li> 
                @endforeach 
            </ul> 
        @else 
            No Notes From Agency
        @endif
      </td>
    </tr>
    @empty 
    <tr> 
        <td colspan="6" class="text-center">No inquiries available.</td> 
    </tr> 
    @endforelse 
  </tbody>
 </table>
</div>
@endsection