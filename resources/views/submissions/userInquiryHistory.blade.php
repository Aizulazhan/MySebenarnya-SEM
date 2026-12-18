@extends('layouts.userlayout')

@section('title', 'List of Submission')

<style>
.submission-list-container {
    background: #fff;
    border-radius: 1.25rem;
    margin: 2rem auto;
    max-width: 1200px; /* widened from 900px */
    min-height: 80vh;
    padding: 2rem 1.5rem;
    box-shadow: none;
    border: 1px solid #e5e7eb;
}
.submission-list-title {
    font-size: 1.25rem;
    font-weight: 700;
    margin-bottom: 1.2rem;
    color: #222;
}
.table-responsive {
    width: 100%;
    overflow-x: auto;
}
.table-submission {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    margin-bottom: 1.2rem;
    font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
    font-size: 0.98rem;
}
.table-submission th, .table-submission td {
    border: 1px solid #e5e7eb;
    padding: 0.65rem 0.7rem;
    text-align: left;
}
.table-submission th {
    background: #f8fafc;
    font-weight: 600;
    color: #222;
}
.action-btn {
    display: flex;
    gap: 0.5rem;
}
.footer-note {
    font-size: 0.85rem;
    color: #888;
    margin-top: 2rem;
    text-align: center;
}
.badge {
    border-radius: 0.5rem;
    font-size: 0.95rem;
    padding: 0.35em 0.9em;
    font-weight: 500;
}
.bg-warning { background: #fff8db !important; color: #b68c00 !important; }
.bg-success { background: #e6f9f2 !important; color: #008060 !important; }
.bg-secondary { background: #f3f4f6 !important; color: #666 !important; }
.bg-info { background: #e6f0fa !important; color: #2563eb !important; }
@media (max-width: 768px) {
    .submission-list-container {
        padding: 1rem 0.5rem;
    }
    .table-submission th, .table-submission td {
        padding: 0.5rem 0.4rem;
    }
}
</style>

@section('content')
<div class="submission-list-container">
    <div class="submission-list-title">List of Submission</div>
    <div class="table-responsive">
        <table class="table-submission">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Service Type</th>
                    <th>Platform</th>
                    <th>Status</th>
                    <th>First URL</th>
                    <th>Submit Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($submissions as $submission)
                    <tr>
                        <td>{{ $submission->id }}</td>
                        <td>{{ $submission->category_id ?? '-' }}</td>
                        <td>{{ $submission->service_type_id ?? '-' }}</td>
                        <td>{{ $submission->platform_id ?? '-' }}</td>
                        <td>
                            @if($submission->status == 'Pending')
                                <span class="badge bg-warning">{{ $submission->status }}</span>
                            @elseif($submission->status == 'Resolved')
                                <span class="badge bg-success">{{ $submission->status }}</span>
                            @elseif($submission->status == 'Draft')
                                <span class="badge bg-secondary">{{ $submission->status }}</span>
                            @else
                                <span class="badge bg-info">{{ $submission->status }}</span>
                            @endif
                        </td>
                        <td>
                            @if(is_array($submission->content_urls) && count($submission->content_urls))
                                <a href="{{ $submission->content_urls[0] }}" target="_blank">
                                    {{ \Illuminate\Support\Str::limit($submission->content_urls[0], 30) }}
                                </a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $submission->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="action-btn">
                                <a href="{{ route('submissions.view', ['submission' => $submission->id]) }}" class="btn btn-primary">View</a>
                                @if(in_array($submission->status, ['Validated', 'Verified']))
                                    <a href="{{ route('submissions.publicView', ['id' => md5($submission->id)]) }}" class="btn btn-outline-secondary">Public View</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
                @if($submissions->isEmpty())
                    <tr>
                        <td colspan="8" class="text-center">No submissions found.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div class="footer-note">
        <div>
            Disclaimer | Privacy Policy | Security Policy
        </div>
        <div>
            Copyright ©2025 MySebenarnya. All Rights Reserved
        </div>
    </div>
</div>
@endsection