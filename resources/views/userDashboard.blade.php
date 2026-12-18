@extends('layouts.userlayout')

@php
    $title = 'Dashboard';
@endphp

@section('content')
 <div class="container mt-4"> 
    <h2>User Dashboard</h2> 
    
    {{-- Search Form --}} 
    <form method="GET" action="{{ route('userDashboard') }}" class="row g-3 mb-4"> 
        <div class="col-md-4"> 
            <label for="keyword" class="form-label">Inquiry ID or Title</label> 
            <input type="text" name="keyword" class="form-control" id="keyword" placeholder="Search ID or Title" value="{{ request('keyword') }}"> 
        </div> 
        <div class="col-md-3"> 
            <label for="start_date" class="form-label">Start Date</label> 
            <input type="date" name="start_date" class="form-control" id="start_date" value="{{ request('start_date') }}"> 
        </div> 
        <div class="col-md-3"> 
            <label for="end_date" class="form-label">End Date</label> 
            <input type="date" name="end_date" class="form-control" id="end_date" value="{{ request('end_date') }}"> 
        </div> 
        <div class="col-md-2 d-flex align-items-end"> 
            <button type="submit" class="btn btn-primary w-100">Search</button> </div> 
    </form> 
    
    {{-- Inquiry Table --}} 
    <div class="table-responsive"> 
        <table class="table table-bordered table-striped"> 
            <thead class="table-dark"> 
                <tr> 
                    <th>ID</th> 
                    <th>Title</th> 
                    <th>Evidence</th> 
                    <th>Date Created</th> 
                    <th>submission Date</th> 
                </tr> 
            </thead> 
            <tbody> 
                @forelse ($inquiries as $inquiry) 
                <tr> 
                    <td>{{ $inquiry->inquiryID }}</td> 
                    <td>{{ $inquiry->title }}</td> 
                    <td>{{ $inquiry->evidence }}</td> 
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
                    <td>{{ $inquiry->submissionDate->format('Y-m-d') }}</td>
                </tr> 
                @empty 
                <tr> 
                    <td colspan="4" class="text-center">No inquiries found.</td> 
                </tr> 
                @endforelse 
            </tbody> 
        </table> 
    </div> 
 </div>
@endsection