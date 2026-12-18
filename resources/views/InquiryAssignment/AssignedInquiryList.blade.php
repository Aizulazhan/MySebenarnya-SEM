
@extends('layouts.agencylayout')

@push('styles')
<style>
.content-area {
    background: #f5f5f5;
    padding: 30px;
    border-radius: 15px;
    min-height: 400px;
}
.content-header {
    margin-bottom: 30px;
}
.content-title {
    font-size: 28px;
    font-weight: 700;
    color: #1F2937;
    margin: 0;
}
.content-body {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    overflow: hidden;
    padding: 30px;
}
.inquiry-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}
.inquiry-table th {
    background: #f8f9fa;
    padding: 15px;
    text-align: left;
    font-weight: 600;
    color: #2c3e50;
    font-size: 14px;
    border-bottom: 2px solid #eee;
}
.inquiry-table td {
    padding: 15px;
    border-bottom: 1px solid #f1f2f6;
    font-size: 14px;
    color: #2c3e50;
}
.inquiry-table tr:hover {
    background: #f8f9fa;
}
.status-badge {
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.status-approve { background: #2ed573; color: white; }
.status-reject { background: #ff4757; color: white; }
.status-pending { background: #ffa502; color: white; }
.action-btn {
    background: #8f99fb;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
}
.action-btn:hover {
    background: #7b85f7;
    transform: translateY(-1px);
    box-shadow: 0 5px 15px rgba(143, 153, 251, 0.4);
}
@media (max-width: 768px) {
    .content-area {
        padding: 10px;
    }
    .content-body {
        padding: 10px;
    }
    .inquiry-table th,
    .inquiry-table td {
        padding: 10px 8px;
    }
}
</style>
@endpush

@section('content')
<div class="content-area">
    <div class="content-header">
        <h1 class="content-title">Assigned Inquiries List</h1>
    </div>
    <div class="content-body">
        <table class="inquiry-table">
            <thead>
                <tr>
                    <th>Submission ID</th>
                    <th>Title</th>
                    <th>Assigned Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->inquiry->inquiryID }}</td>
                    <td>{{ $assignment->inquiry->title }}</td>
                    <td>{{ \Carbon\Carbon::parse($assignment->assignDate)->format('d/m/Y') }}</td>
                    <td>
                        <span class="status-badge status-{{ strtolower($assignment->assignmentStatus) }}">
                            {{ $assignment->assignmentStatus }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('assignedInquiry.details', $assignment->assignmentID) }}">
                            <button class="action-btn">View Inquiry Details</button>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        // Optionally, you can remove this alert if not needed
        // alert('View Inquiry Details clicked for this row');
    });
});
document.querySelectorAll('.inquiry-table tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.transform = 'translateX(5px)';
        this.style.transition = 'all 0.3s ease';
    });
    row.addEventListener('mouseleave', function() {
        this.style.transform = 'translateX(0)';
    });
});
</script>
@endpush