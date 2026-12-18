@extends('layouts.userlayout')

@section('title', 'Additional Details')

<style>
.userInquirySubmit2-container {
    background: #fff;
    border-radius: 8px;
    margin: 2rem auto;
    max-width: 900px;
    padding: 2rem 2.5rem 1.5rem 2.5rem;
    box-shadow: 0 2px 16px rgba(0,0,0,0.07);
    border: 1.5px solid #e0e7ea;
}
.userInquirySubmit2-title {
    font-size: 1.35rem;
    font-weight: 700;
    margin-bottom: 1.5rem;
}
.form-label {
    font-weight: 600;
    margin-bottom: 0.3rem;
}
.input-group {
    display: flex;
    gap: 0.5rem;
}
.input-group .form-control {
    flex: 1 1 auto;
}
.add-url-btn {
    width: 44px;
    height: 44px;
    font-size: 2rem;
    background: #fff;
    border: 2px solid #008080;
    color: #008080;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background 0.2s, color 0.2s;
}
.add-url-btn:hover {
    background: #008080;
    color: #fff;
}
.upload-section {
    margin-top: 1.5rem;
}
.upload-label {
    font-weight: 600;
    color: #008080;
    display: flex;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.7rem;
}
.upload-label i {
    font-size: 1.3rem;
}
.upload-boxes {
    display: flex;
    gap: 1.5rem;
    margin-top: 1rem;
}
.upload-box {
    flex: 1 1 0;
    border: 2px dashed #008080;
    border-radius: 10px;
    min-height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #008080;
    background: #f8fafc;
    cursor: pointer;
    transition: border 0.2s, background 0.2s;
    text-align: center;
    font-size: 1rem;
    padding: 1.2rem 0.5rem;
}
.upload-box:hover {
    border-color: #1a7f7a;
    background: #e0f7fa;
}
.upload-note {
    font-size: 0.93rem;
    color: #888;
    margin-top: 0.5rem;
    text-align: right;
}
.terms-row {
    margin-top: 1.5rem;
    display: flex;
    align-items: center;
    gap: 0.7rem;
}
.terms-row label {
    font-size: 1rem;
    font-weight: 400;
}
.action-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 1rem;
    margin-top: 2rem;
}
.btn-outline-teal {
    border: 2px solid #008080;
    color: #008080;
    background: #fff;
    border-radius: 6px;
    padding: 0.6rem 2.2rem;
    font-weight: 600;
    font-size: 1.08rem;
    transition: background 0.2s, color 0.2s;
}
.btn-outline-teal:hover {
    background: #008080;
    color: #fff;
}
.btn-teal {
    background: #008080;
    color: #fff;
    border: 2px solid #008080;
    border-radius: 6px;
    padding: 0.6rem 2.2rem;
    font-weight: 600;
    font-size: 1.08rem;
    transition: background 0.2s, color 0.2s;
}
.btn-teal:hover {
    background: #1a7f7a;
    border-color: #1a7f7a;
    color: #fff;
}
.notification-message {
    display: none;
    margin-bottom: 1.2rem;
    padding: 0.9rem 1.2rem;
    background: #e6f9f2;
    color: #008060;
    border: 1.5px solid #008060;
    border-radius: 7px;
    font-weight: 600;
    font-size: 1.08rem;
    text-align: center;
    z-index: 10;
}
@media (max-width: 900px) {
    .userInquirySubmit2-container {
        max-width: 98vw;
        padding: 1rem 0.5rem;
    }
    .upload-boxes {
        flex-direction: column;
        gap: 1rem;
    }
}
</style>

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="userInquirySubmit2-container" style="margin:0; max-width:1200px; width:100%; border-radius:1.5rem; box-shadow:0 2px 24px rgba(26,127,122,0.10); border:1.5px solid #e0e7ea; padding:2.5rem 3.5rem 2rem 3.5rem; background:#fff;">
        <!-- Notification message -->
        <div id="submission-notification" class="notification-message">
            Submission in progress...
        </div>
        @if(session('success'))
            <div class="alert alert-success" style="margin-bottom:1rem;">
                {{ session('success') }}
            </div>
        @endif
        <div class="userInquirySubmit2-title">2. Additional Details</div>
        <form method="POST" action="{{ $readonly ? '#' : route('submissions.update-userInquirySubmit2', ['submission' => $submission->id]) }}" enctype="multipart/form-data" id="userInquirySubmit2Form">
            @csrf
            @if(!$readonly)
                @method('PUT')
            @endif
            <div class="mb-3">
                <label class="form-label">Specific URLs of the Content</label>
                <div class="input-group">
                    @php
                        $urls = old('content_urls', $submission->content_urls ?? []);
                        if (!is_array($urls)) $urls = [];
                        if (empty($urls)) $urls = [''];
                    @endphp
                    @foreach($urls as $i => $url)
                        <input type="url" class="form-control mb-2" name="content_urls[]" placeholder="Enter URL"
                            value="{{ $url }}" {{ $readonly ? 'readonly disabled' : '' }}>
                    @endforeach
                    @if(!$readonly)
                    <button type="button" class="add-url-btn" title="Add URL" onclick="addUrlInput()">
                        <span>+</span>
                    </button>
                    @endif
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">User name / ID of the account <span class="text-muted">(Optional)</span></label>
                <input type="text" class="form-control" name="account_id" placeholder="Enter username or ID"
                    value="{{ old('account_id', $submission->account_id) }}" {{ $readonly ? 'readonly disabled' : '' }}>
            </div>
            <div class="mb-3">
                <label class="form-label">Inquiry Description <span class="text-danger">*</span></label>
                <input type="text" class="form-control mb-2" name="inquiry_title" placeholder="Title"
                    value="{{ old('inquiry_title', $submission->title) }}" {{ $readonly ? 'readonly disabled' : '' }} required>
                <textarea class="form-control" name="inquiry_description" rows="3" placeholder="Write your inquiry..." {{ $readonly ? 'readonly disabled' : '' }} required>{{ old('inquiry_description', $submission->description) }}</textarea>
            </div>
            <div class="upload-section">
                <div class="upload-label">
                    <i class="fa fa-upload"></i>
                    Upload Attachment
                </div>
                <div class="upload-boxes">
                    <label class="upload-box">
                        <input type="file" name="screenshot[]" accept="image/*" multiple style="display:none;" {{ $readonly ? 'disabled' : '' }}>
                        <i class="fa fa-image me-2"></i> Screenshot of Content
                    </label>
                    <label class="upload-box">
                        <input type="file" name="others[]" multiple style="display:none;" {{ $readonly ? 'disabled' : '' }}>
                        <i class="fa fa-paperclip me-2"></i> Others
                    </label>
                </div>
                <div class="upload-note">
                    Max files per upload: 20, Max size per file: 20 MB
                </div>
            </div>
            <div class="terms-row">
                <input type="checkbox" id="agree" name="agree" {{ $readonly ? 'disabled' : '' }} {{ old('agree', $submission->status == 'Pending' ? 'checked' : '') }} required>
                <label for="agree">I agree to the <a href="#" target="_blank">terms and conditions</a></label>
            </div>
            @if(!$readonly)
            <div class="action-buttons">
                <button type="button" class="btn btn-secondary" onclick="window.history.back()">Back</button>
                <button type="submit" class="btn btn-primary" id="submitBtn">Submit</button>
            </div>
            @endif
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function addUrlInput() {
    var group = document.querySelector('.input-group');
    var input = document.createElement('input');
    input.type = 'url';
    input.name = 'content_urls[]';
    input.className = 'form-control mb-2';
    input.placeholder = 'Enter URL';
    group.insertBefore(input, group.querySelector('.add-url-btn'));
}

// Show notification on submit
document.addEventListener('DOMContentLoaded', function() {
    var form = document.getElementById('userInquirySubmit2Form');
    var submitBtn = document.getElementById('submitBtn');
    var notification = document.getElementById('submission-notification');
    if(form && submitBtn && notification) {
        form.addEventListener('submit', function() {
            notification.style.display = 'block';
            notification.textContent = 'Submission in progress...';
            // Optionally, hide after a few seconds:
            setTimeout(function() {
                notification.textContent = 'Submission completed!';
            }, 2000);
        });
    }
});
</script>
@endsection
