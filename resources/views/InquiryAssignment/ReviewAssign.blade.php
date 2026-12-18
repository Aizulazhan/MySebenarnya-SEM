
@extends('layouts.adminlayout')

@section('content')
<style>
.form-container {
    display: flex;
    gap: 30px;
    background: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
.form-section {
    flex: 2;
}
.assign-section {
    flex: 1;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    height: fit-content;
}
.form-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.form-group {
    flex: 1;
    display: flex;
    flex-direction: column;
}
.form-group.full-width {
    flex: 100%;
}
.form-group label {
    font-weight: bold;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}
.form-group input, .form-group textarea {
    padding: 10px;
    border: 2px solid #d1d5db;
    border-radius: 4px;
    font-size: 14px;
    background: #f9fafb;
}
.form-group input[readonly], .form-group textarea[readonly] {
    background: #f3f4f6;
    color: #6b7280;
}
.form-group textarea {
    height: 80px;
    resize: vertical;
}
.attachment-box, .comment-box {
    border: 2px solid #d1d5db;
    border-radius: 4px;
    padding: 20px;
    text-align: center;
    color: #9ca3af;
    background: #f9fafb;
    min-height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.dropdown-container {
    margin-bottom: 30px;
}
.dropdown-container label {
    font-weight: bold;
    color: #374151;
    margin-bottom: 10px;
    display: block;
    font-size: 14px;
}
.agency-dropdown {
    width: 100%;
    padding: 12px;
    border: 2px solid #d1d5db;
    border-radius: 4px;
    font-size: 14px;
    background: white;
    cursor: pointer;
}
.action-buttons {
    display: flex;
    gap: 10px;
}
.btn-assign {
    background: #7c3aed;
    color: white;
    flex: 1;
}
.btn-assign:hover {
    background: #6d28d9;
}
.btn-cancel {
    background: #6b7280;
    color: white;
    flex: 1;
}
.btn-cancel:hover {
    background: #4b5563;
}
.btn {
    padding: 8px 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
    transition: all 0.3s;
}
.readonly-field {
    background: #f8f9fa;
    border: 1px solid #ced4da;
    padding: 8px 12px;
    border-radius: 4px;
}
.alert-info {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    padding: 10px;
    margin-bottom: 20px;
    border-radius: 4px;
}
</style>



<main class="content">
    <h1 class="content-title">Review and Assign</h1>
    <div class="form-container">
        <div class="form-section">
            <div class="form-row">
                <div class="form-group">
                    <label>Submission ID</label>
                    <input type="text" value="{{$inquiry->inquiryID}}" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" value="{{$inquiry->title}}" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Category</label>
                    <input type="text" value="{{$inquiry->categoryName}}" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>User name/ ID</label>
                    <input type="text" value="{{ $inquiry->user->username }}" readonly>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group full-width">
                    <label>Inquiry Description</label>
                    <textarea readonly>{{$inquiry->categoryDescription}}</textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Uploaded Attachment</label>
                    <div class="attachment-box">
                        @if($inquiry->file_path)
                            <a href="{{ asset('storage/' . $inquiry->file_path) }}" target="_blank">View Attachment</a>
                        @else
                            -
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="assign-section">
            {{-- READ-ONLY VIEW FOR ACCEPTED ASSIGNMENTS (ONLY IF viewOnly MODE IS SET) --}}
            @if(request('viewOnly') && isset($assignment) && $assignment->assignmentStatus === 'Accepted')
                <div class="alert alert-info">
                    <label>Assignment Status: Accepted</label>
                </div>
                <div class="dropdown-container">
                    <label>ASSIGNED AGENCY</label>
                    <div class="readonly-field">
                        @php
                            $assignedAgency = $agencies->where('agencyID', $assignment->agencyID)->first();
                        @endphp
                        {{ $assignment->agencyID }}. {{ $assignedAgency->agencyType ?? 'Agency Information' }}
                    </div>
                </div>
                @if($assignment->comments)
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Comments</label>
                    <div class="readonly-field" style="min-height: 60px;">
                        {{ $assignment->comments }}
                    </div>
                </div>
                @endif
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Assigned by Admin ID</label>
                    <div class="readonly-field">
                        {{ $assignment->adminID }}
                    </div>
                </div>
                <div class="action-buttons">
                    <a href="/inquirylists" class="btn btn-cancel">Back to List</a>
                </div>
            @else
                {{-- EDITABLE FORM FOR NEW OR REASSIGNMENT --}}
                <form action="{{ route('inquiry.assign') }}" method="POST">
                    @csrf
                    <input type="hidden" name="inquiryID" value="{{ $inquiry->inquiryID }}">
                    <input type="hidden" name="adminID" value="">
                    <div class="dropdown-container">
                        <label>CHOOSE AGENCY</label>
                        <select name="agencyID" class="agency-dropdown" required>
                            <option value="">Choose Agency</option>
                            @foreach ($agencies as $agency)
                                <option value="{{ $agency->agencyID }}">{{ $agency->agencyID }}. {{ $agency->agencyType }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group" style="margin-bottom: 20px;">
                        <label>Comments (Optional)</label>
                        <textarea name="comments" class="agency-dropdown" style="height: 60px;"></textarea>
                        <br>
                        <input type="text" name="adminID" required placeholder="Enter Admin ID">
                    </div>
                    <div class="action-buttons">
                        <button type="submit" class="btn btn-assign">Assign</button>
                        <a href="/inquirylists" class="btn btn-cancel">Cancel</a>
                    </div>
                </form>
            @endif
        </div>
    </div>
</main>
@endsection