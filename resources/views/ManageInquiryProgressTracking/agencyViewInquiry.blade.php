@extends('layouts.agencylayout')

@php
  $title = 'Agency View Inquiry';
@endphp

@section('content')
<div class="container"> 
  <h2>Assigned Inquiries</h2> 
  @if (session('success'))
    <div class="alert alert-warning mt-2" role="alert">
      {{ session('success') }}
    </div>
  @endif
  @if (session('error'))
    <div class="alert alert-warning mt-2" role="alert">
      {{ session('error') }}
    </div>
  @endif

  <table class="table table-bordered"> 
    <thead> 
      <tr> 
        <th>Inquiry ID</th> 
        <th>Title</th> 
        <th>Assigned Date</th> 
        <th>Status</th>
        <th>Action</th> 
        
      </tr> 
    </thead> 
    <tbody> 
    
    @forelse($assignedInquiries as $assignment)
      @php $inquiry = $assignment->inquiry; @endphp
      <tr> 
        <td>{{ $inquiry->inquiryID }}</td> 
        <td>{{ $inquiry->title }}</td> 
        <td>{{ $assignment->assignDate }}</td>
        <td>
          @switch($inquiry->inquiryStatus)
            @case('underReview') <span class="badge bg-info">Under Review</span> @break
            @case('underInvestigate') <span class="badge bg-warning text-dark">Under Investigation</span> @break
            @case('true') <span class="badge bg-success">Verified True</span> @break
            @case('fake') <span class="badge bg-danger">Identified Fake</span> @break
            @case('rejected') <span class="badge bg-secondary">Rejected</span> @break
            @case('lackOfInfo') <span class="badge bg-dark">Lack of Info</span> @break
            @default <span class="badge bg-secondary">{{ $inquiry->inquiryStatus }}</span>
          @endswitch
        </td> 
        <td> 
          @php
            $isFinal = in_array($inquiry->inquiryStatus, ['true', 'fake', 'rejected', 'lackOfInfo']);
          @endphp
          <button class="btn btn-info btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#viewModal{{ $inquiry->inquiryID }}"                  >
            View Inquiry
          </button>
          <button class="btn btn-secondary btn-sm" 
                  data-bs-toggle="modal" 
                  data-bs-target="#progressModal{{ $inquiry->inquiryID }}"
                  {{ $isFinal ? 'disabled' : '' }}>
            Add Progress Note
          </button>
          <a href="{{ route('assignedInquiry.details', $assignment->assignmentID) }}" 
           class="btn btn-primary btn-sm">
          View Inquiry Details
          </a>
        </td>
      </tr>

      {{-- View Inquiry Modal --}}
      <div class="modal fade" id="viewModal{{ $inquiry->inquiryID }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Inquiry Details</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p><strong>Title:</strong> {{ $inquiry->title }}</p>
              <p><strong>Evidence:</strong> {{ $inquiry->evidence }}</p>

              @if($inquiry->inquiryStatus === 'underReview')
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#investigateModal{{ $inquiry->inquiryID }}">Investigate</button>
                <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#finalModalRejected{{ $inquiry->inquiryID }}">Rejected (Wrong Agency)</button>
                <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#finalModalLack{{ $inquiry->inquiryID }}">Rejected (Lack of Info)</button>
              @elseif($inquiry->inquiryStatus === 'underInvestigate')
                <div class="btn-group" role="group">
                  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#finalModalTrue{{ $inquiry->inquiryID }}">Verified as True</button>
                  <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#finalModalFake{{ $inquiry->inquiryID }}">Identified as Fake</button>
                  <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#finalModalRejected{{ $inquiry->inquiryID }}">Rejected (Wrong Agency)</button>
                  <button class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#finalModalLack{{ $inquiry->inquiryID }}">Rejected (Lack of Info)</button>
                </div>
              @endif
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      {{-- Investigate Modal --}}
      <div class="modal fade" id="investigateModal{{ $inquiry->inquiryID }}" tabindex="-1">
        <div class="modal-dialog">
          <form method="POST" action="{{ route('startInvestigation', $inquiry->inquiryID) }}">
            @csrf
            @method('PATCH')
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Start Investigation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Officer In Charge</label>
                  <input type="text" class="form-control" name="officer_name" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Action Description</label>
                  <textarea class="form-control" name="description" rows="3" required></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-success">Start Investigation</button>
              </div>
            </div>
          </form>
        </div>
      </div>

      {{-- Final Action Modals --}}
      @php
        $finalActions = [
          'true' => 'Verified as True',
          'fake' => 'Identified as Fake',
          'rejected' => 'Rejected (Wrong Agency)',
          'lackOfInfo' => 'Rejected (Lack of Info)'
        ];
      @endphp

      @foreach($finalActions as $statusValue => $statusLabel)
      <div class="modal fade" id="finalModal{{ ucfirst($statusValue) }}{{ $inquiry->inquiryID }}" tabindex="-1">
        <div class="modal-dialog">
          <form method="POST" action="{{ route('updateStatus', $inquiry->inquiryID) }}" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $statusValue }}">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">{{ $statusLabel }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Important Note</label>
                  <textarea name="important_note" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Upload Supporting File (optional)</label>
                  <input type="file" name="supporting_file" class="form-control">
                </div>
                <div class="mb-3">
                  <label class="form-label">Explanation of Action Taken</label>
                  <textarea name="action_description" class="form-control" required></textarea>
                </div>
                <div class="mb-3">
                  <label class="form-label">Officer Name</label>
                  <input type="text" name="officer_name" class="form-control" required>
                </div>
                <div class="mb-3">
                  <label class="form-label">Message to inquiry sender</label>
                  <textarea name="notification_message" class="form-control" required></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Submit Action</button>
              </div>
            </div>
          </form>
        </div>
      </div>
      @endforeach

      {{-- Add Progress Note Modal --}}
      <div class="modal fade" id="progressModal{{ $inquiry->inquiryID }}" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
          <form method="POST" action="{{ route('addProgressNote', $inquiry->inquiryID) }}">
            @csrf
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Add Progress Note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <div class="mb-3">
                  <label class="form-label">Message to Admin</label>
                  <textarea name="message" class="form-control" rows="3" required></textarea>
                </div>
              </div>
              <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Send Note</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              </div>
            </div>
          </form>
        </div>
      </div>

    @empty
      <tr>
        <td colspan="4">No assigned inquiries found.</td>
      </tr>
    @endforelse
    </tbody>
  </table>
</div>
@endsection
