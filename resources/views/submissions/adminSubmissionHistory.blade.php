@extends('layouts.adminlayout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Submission History</h2>
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <!-- Search and Filter Form -->
    <form method="GET" action="{{ route('submissions.adminSubmissionHistory') }}" class="row g-3 mb-3">
        <div class="col-md-3">
            <input type="text" name="keyword" class="form-control" placeholder="Search by ID, Category, etc."
                value="{{ request('keyword') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All Statuses</option>
                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Verified" {{ request('status') == 'Verified' ? 'selected' : '' }}>Verified</option>
                <option value="Approved" {{ request('status') == 'Approved' ? 'selected' : '' }}>Approved</option>
                <option value="Discarded" {{ request('status') == 'Discarded' ? 'selected' : '' }}>Discarded</option>
                <!-- Add more statuses as needed -->
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="date" class="form-control" value="{{ request('date') }}">
        </div>
        <div class="col-md-4 d-flex align-items-center gap-2">
            <button type="submit" class="btn btn-primary btn-sm px-4">Search / Filter</button>
            <a href="{{ route('submissions.adminSubmissionHistory') }}" class="btn btn-outline-secondary btn-sm px-4">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th class="fw-bold">ID</th>
                    <th class="fw-bold">Category</th>
                    <th class="fw-bold">Service Type</th>
                    <th class="fw-bold">Platform</th>
                    <th class="fw-bold">Date</th>
                    <th class="fw-bold">Status</th>
                    <th class="fw-bold">Agency Assign</th>
                    <th class="fw-bold">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($submissions as $submission)
                <tr>
                    <td>{{ $submission->id }}</td>
                    <td>{{ $submission->category_id ?? '-' }}</td>
                    <td>{{ $submission->service_type_id ?? '-' }}</td>
                    <td>{{ $submission->platform_id ?? '-' }}</td>
                    <td>{{ $submission->created_at ? $submission->created_at->format('Y-m-d H:i') : '-' }}</td>
                    <td>{{ ucfirst($submission->status) }}</td>
                    <td>
                        @if($submission->status === 'verify')
                            {{ $submission->agency->name ?? '-' }}
                        @else
                            -
                        @endif
                    </td>
                    <td>

                        <a href="{{ route('adminView', ['id' => $submission->id, 'source' => 'history']) }}" class="btn btn-outline-info btn-sm ms-1">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center">No submissions found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

