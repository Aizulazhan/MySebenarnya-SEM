@extends('layouts.adminlayout')

@section('title', 'Submission Summary')

<style>
/* ...existing code from view.blade.php... */
.page-center-box-wrapper {
    min-height: 70vh;
    display: flex;
    /* Add margin-top to move the box downward */
    margin-top: 60px;
    background: linear-gradient(90deg, #f8fafc 60%, #e0f7fa 100%);
}
.userInquirySubmit2-container {
    background: #fff;
    border-radius: 16px;
    max-width: 900px;
    width: 100%;
    padding: 2.5rem 2.5rem 2rem 2.5rem;
    box-shadow: 0 2px 24px rgba(0,0,0,0.10);
    border: 1.5px solid #e0e7ea;
    margin: 0 auto;
    display: flex;
    flex-direction: column;
    
}
.userInquirySubmit2-title {
    font-size: 1.5rem;
    font-weight: 700;
    margin-bottom: 2rem;
}
.summary-label {
    font-weight: 600;
    color: #008080;
    margin-bottom: 0.2rem;
    display: block;
}
.summary-value {
    margin-bottom: 1.2rem;
    color: #222;
    font-size: 1.08rem;
    word-break: break-all;
    display: block;
}
.summary-section {
    margin-bottom: 2rem;
    width: 100%;
    display: flex;
    flex-direction: column;
    /* align-items: center; */ /* Remove this line to avoid centering text */
}
.d-flex.justify-content-end {
    justify-content: center !important;
    display: flex;
    width: 100%;
}
@media (max-width: 500px) {
    .userInquirySubmit2-container {
        max-width: 98vw;
        padding: 1rem 0.5rem;
    }
}
</style>

@section('content')
<div class="page-center-box-wrapper">
    <div class="userInquirySubmit2-container">
        <div class="userInquirySubmit2-title">Submission Summary</div>
        <div class="summary-section">
            <div class="summary-label">Type of Service</div>
            <div class="summary-value">{{ $submission->service_type_id ?? '-' }}</div>
            <div class="summary-label">Category</div>
            <div class="summary-value">{{ $submission->category_id ?? '-' }}</div>
            <div class="summary-label">Platform</div>
            <div class="summary-value">{{ $submission->platform_id ?? '-' }}</div>
            <div class="summary-label">Status</div>
            <div class="summary-value">
                @if(strtolower($submission->status) == 'pending')
                    <span class="badge bg-warning">{{ $submission->status }}</span>
                @elseif(strtolower($submission->status) == 'resolved')
                    <span class="badge bg-success">{{ $submission->status }}</span>
                @elseif(strtolower($submission->status) == 'draft')
                    <span class="badge bg-secondary">{{ $submission->status }}</span>
                @elseif(strtolower($submission->status) == 'validated')
                    <span class="badge bg-success">{{ $submission->status }}</span>
                @else
                    <span class="badge bg-info">{{ $submission->status }}</span>
                @endif
            </div>
        </div>
        <div class="summary-section">
            <div class="summary-label">Specific URLs of the Content</div>
            <div class="summary-value">
                @if(is_array($submission->content_urls) && count($submission->content_urls))
                    @foreach($submission->content_urls as $url)
                        <div><a href="{{ $url }}" target="_blank">{{ $url }}</a></div>
                    @endforeach
                @else
                    <span>-</span>
                @endif
            </div>
            <div class="summary-label">User name / ID of the account</div>
            <div class="summary-value">{{ $submission->account_id ?: '-' }}</div>
            <div class="summary-label">Inquiry Title</div>
            <div class="summary-value">{{ $submission->title ?: '-' }}</div>
            <div class="summary-label">Inquiry Description</div>
            <div class="summary-value">{{ $submission->description ?: '-' }}</div>
            <div class="summary-label">Attachments</div>
            <div class="summary-value">
                @php
                    $screenshots = $submission->screenshot_paths ?? [];
                    $others = $submission->other_paths ?? [];
                @endphp
                @if((is_array($screenshots) && count($screenshots)) || (is_array($others) && count($others)))
                    @if(is_array($screenshots) && count($screenshots))
                        <div class="mb-2"><strong>Screenshots:</strong></div>
                        @foreach($screenshots as $file)
                            <div>
                                <a href="{{ asset('storage/' . $file) }}" target="_blank">
                                    {{ basename($file) }}
                                </a>
                            </div>
                        @endforeach
                    @endif
                    @if(is_array($others) && count($others))
                        <div class="mb-2 mt-2"><strong>Other Attachments:</strong></div>
                        @foreach($others as $file)
                            <div>
                                <a href="{{ asset('storage/' . $file) }}" target="_blank">
                                    {{ basename($file) }}
                                </a>
                            </div>
                        @endforeach
                    @endif
                @else
                    <span>-</span>
                @endif
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center" style="width: 100%;">
            <a href="{{ request('source') == 'inquiry' ? route('submissions.adminViewInquiry') : route('submissions.adminSubmissionHistory') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Admin List
            </a>
            <div>
                @if(request('source') == 'inquiry')
                    @if(strtolower($submission->status) == 'pending')
                    <form id="validateForm" action="{{ route('admin.submissions.validate', $submission->id) }}" method="POST" style="display:inline-block; margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-success" id="validateBtn">
                            <i class="fas fa-check me-2"></i>flagged
                        </button>
                    </form>
                    @endif
                    @if(strtolower($submission->status) != 'discarded')
                    <form id="discardForm" action="{{ route('admin.submissions.discard', $submission->id) }}" method="POST" style="display:inline-block; margin-left: 8px;">
                        @csrf
                        <button type="submit" class="btn btn-danger" id="discardBtn">
                            <i class="fas fa-times me-2"></i>Discarded
                        </button>
                    </form>
                    @endif
                @endif
            </div>
        </div>
        @if(session('validated') || session('status'))
            <div class="alert alert-success mt-3" id="validatedMsg">
                {{ session('validated') ?? session('status') }}
            </div>
        @endif
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('validateForm');
    if(form) {
        form.addEventListener('submit', function(e) {
            if(!confirm('Are you sure you want to validate this submission?')) {
                e.preventDefault();
            }
        });
    }
    var discardForm = document.getElementById('discardForm');
    if(discardForm) {
        discardForm.addEventListener('submit', function(e) {
            if(!confirm('Are you sure you want to discard this submission?')) {
                e.preventDefault();
            }
        });
    }
});
</script>
@endsection

