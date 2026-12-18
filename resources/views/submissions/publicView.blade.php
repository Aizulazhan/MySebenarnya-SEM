@extends('layouts.userlayout')

@section('title', 'Public Submissions')

@section('content')
<div class="container py-4">
    <h2>Public Submissions</h2>

    <!-- Search and Filter Form -->
    <form method="GET" class="row g-3 mb-4">
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search by title" value="{{ request('search') }}">
        </div>
        <div class="col-md-2">
            <select name="category" class="form-select">
                <option value="" {{ request('category') == '' ? 'selected' : '' }}>All Categories</option>
                <option value="Technical Issues" {{ request('category') == 'Technical Issues' ? 'selected' : '' }}>Technical Issues</option>
                <option value="Service Quality" {{ request('category') == 'Service Quality' ? 'selected' : '' }}>Service Quality</option>
                <option value="Billing Dispiute" {{ request('category') == 'Billing Dispiute' ? 'selected' : '' }}>Billing Dispiute</option>
                <option value="Content Violation" {{ request('category') == 'Content Violation' ? 'selected' : '' }}>Content Violation</option>
                <option value="Privacy Concern" {{ request('category') == 'Privacy Concern' ? 'selected' : '' }}>Privacy Concern</option>

                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name ?? $cat->id }}
                    </option>
                @endforeach
            </select>
        </div>
        <!-- Submission Date Filter -->
        <div class="col-md-2">
            <input type="date" name="submission_date" class="form-control" value="{{ request('submission_date') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Submission Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($submissions as $submission)
                <tr>
                    <td>{{ $submission->title }}</td>
                    <td>{{ $submission->category->name ?? $submission->category_id ?? '-' }}</td>
                    <td>{{ $submission->created_at->format('Y-m-d') }}</td>
                    <td>{{ $submission->status }}</td>
                    <td>
                        <a href="{{ route('submissions.publicView', $submission->id) }}" class="btn btn-primary btn-sm">View</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No public submissions found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection