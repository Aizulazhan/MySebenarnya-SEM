@extends('layouts.agencylayout')
@section('content')

<style>
/* All your custom styles from the original file */
.content-area {
    flex: 1;
    background: #f5f5f5;
    padding: 30px;
    overflow-y: auto;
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
.details-form {
    max-width: 800px;
    margin: 0 auto;
}
.form-group {
    margin-bottom: 25px;
}
.form-group label {
    display: block;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
    font-size: 14px;
}
.form-group input,
.form-group textarea {
    width: 100%;
    padding: 12px;
    border: 2px solid #E5E7EB;
    border-radius: 8px;
    font-size: 14px;
    background: #F9FAFB;
    color: #374151;
    transition: border-color 0.3s ease;
}
.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #8F99FB;
}
.form-group input[readonly],
.form-group textarea[readonly] {
    background: #F3F4F6;
    color: #6B7280;
    cursor: not-allowed;
}
.form-group textarea {
    min-height: 100px;
    resize: vertical;
}
.inquiry-description {
    min-height: 120px;
    background: #FEF3C7;
    border: 2px solid #F59E0B;
    color: #92400E;
}
.action-buttons {
    display: flex;
    gap: 15px;
    margin-top: 40px;
    justify-content: flex-end;
    padding-top: 30px;
    border-top: 1px solid #E5E7EB;
}
.btn {
    padding: 12px 30px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    transition: all 0.3s ease;
    min-width: 120px;
}
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.btn-accept {
    background: #10B981;
    color: white;
}
.btn-accept:hover:not(:disabled) {
    background: #059669;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(16, 185, 129, 0.4);
}
.btn-reject {
    background: #EF4444;
    color: white;
}
.btn-reject:hover:not(:disabled) {
    background: #DC2626;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(239, 68, 68, 0.4);
}
.btn-back {
    background: #6B7280;
    color: white;
}
.btn-back:hover {
    background: #4B5563;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(107, 114, 128, 0.4);
}
.btn-submit {
    background: #F59E0B;
    color: white;
    margin-top: 10px;
}
.btn-submit:hover:not(:disabled) {
    background: #D97706;
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(245, 158, 11, 0.4);
}
#rejection-reason-group {
    display: none;
    margin-top: 20px;
    padding: 20px;
    background: #FEF2F2;
    border: 2px solid #FECACA;
    border-radius: 8px;
}
.alert {
    padding: 12px 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
}
.alert-success {
    background: #D1FAE5;
    color: #065F46;
    border: 1px solid #A7F3D0;
}
.alert-error {
    background: #FEF2F2;
    color: #991B1B;
    border: 1px solid #FECACA;
}
.loading {
    opacity: 0.6;
    pointer-events: none;
}
@media (max-width: 768px) {
    .content-area {
        padding: 15px;
    }
    .details-form {
        padding: 0;
    }
    .action-buttons {
        flex-direction: column;
        align-items: stretch;
    }
    .btn {
        width: 100%;
        margin-bottom: 10px;
    }
}
</style>



<div class="content-area" data-assignment-id="{{ $assignment->assignmentID }}" data-agency-id="{{ $agencyID }}">
    <div class="content-header">
        <h1 class="content-title">Assigned Inquiries Details</h1>
    </div>
    <div class="content-body">
        <!-- Alert Messages -->
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form class="details-form">
            <div class="form-group">
                <label>Assignment ID</label>
                <input type="text" value="{{ $assignment->assignmentID }}" readonly>
            </div>
            <div class="form-group">
                <label>Title</label>
                <input type="text" value="{{ $assignment->inquiry->title ?? 'N/A' }}" readonly>
            </div>
            <div class="form-group">
                <label>Category</label>
                <input type="text" value="{{ $assignment->inquiry->categoryName ?? 'N/A' }}" readonly>
            </div>
            <div class="form-group">
                <label>Inquiry Description</label>
                <textarea class="inquiry-description" readonly>{{ $assignment->inquiry->categoryDescription ?? 'No description provided' }}</textarea>
            </div>
            <div class="form-group">
                <label>Assignment Status</label>
                <input type="text" value="{{ $assignment->assignmentStatus }}" readonly>
            </div>
            <div class="form-group">
                <label>Assignment Date</label>
                <input type="text" value="{{ $assignment->assignDate }}" readonly>
            </div>
            @if($assignment->comments)
            <div class="form-group">
                <label>Admin Comments</label>
                <textarea readonly>{{ $assignment->comments }}</textarea>
            </div>
            @endif

            <!-- Rejection Reason Section -->
            <div class="form-group" id="rejection-reason-group">
                <label for="rejection-reason">Rejection Reason</label>
                <textarea id="rejection-reason" name="rejection-reason" placeholder="State the reason for rejection..." maxlength="255"></textarea>
                <small style="color: #6B7280;">Maximum 255 characters</small>
                <button type="button" id="submit-reject" class="btn btn-submit">Submit Rejection</button>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                @if($assignment->assignmentStatus === 'Pending')
                    <button type="button" class="btn btn-accept" id="accept-btn">ACCEPT</button>
                    <button type="button" class="btn btn-reject" id="reject-btn">REJECT</button>
                @endif
                <a href="{{route('agencyViewInquiry')}}">
                <button type="button" class="btn btn-back" id="back-btn">BACK</button>
                </a>
            </div>
        </form>
    </div>
</div>



<script>
const contentArea = document.querySelector('.content-area');
const assignmentID = contentArea.getAttribute('data-assignment-id');
const agencyID = contentArea.getAttribute('data-agency-id');
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

const acceptBtn = document.getElementById('accept-btn');
const rejectBtn = document.getElementById('reject-btn');
const backBtn = document.getElementById('back-btn');
const submitRejectBtn = document.getElementById('submit-reject');
const rejectionGroup = document.getElementById('rejection-reason-group');
const rejectionTextarea = document.getElementById('rejection-reason');

// Utility function to show loading state
function setLoading(element, isLoading) {
    if (isLoading) {
        element.disabled = true;
        element.classList.add('loading');
    } else {
        element.disabled = false;
        element.classList.remove('loading');
    }
}

// Utility function to show alerts
function showAlert(message, type = 'error') {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    const contentBody = document.querySelector('.content-body');
    contentBody.insertBefore(alertDiv, contentBody.firstChild);
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Menu active highlight
document.querySelectorAll('.menu-item').forEach(item => {
    item.addEventListener('click', function (e) {
        e.preventDefault();
        document.querySelectorAll('.menu-item').forEach(m => m.classList.remove('active'));
        this.classList.add('active');
    });
});

// Back button functionality
if (backBtn) {
    backBtn.addEventListener('click', function () {
        window.location.href = `/agencyViewInquiry/${agencyID}`;
    });
}

// Show rejection reason field
if (rejectBtn) {
    rejectBtn.addEventListener('click', function () {
        rejectionGroup.style.display = 'block';
        rejectionTextarea.focus();
        rejectionGroup.scrollIntoView({ behavior: 'smooth', block: 'center' });
    });
}

// Submit rejection
if (submitRejectBtn) {
    submitRejectBtn.addEventListener('click', function () {
        const reason = rejectionTextarea.value.trim();
        if (!reason) {
            showAlert('Please enter a rejection reason.');
            rejectionTextarea.focus();
            return;
        }
        if (reason.length > 255) {
            showAlert('Rejection reason cannot exceed 255 characters.');
            rejectionTextarea.focus();
            return;
        }
        if (!confirm('Are you sure you want to reject this inquiry?')) {
            return;
        }
        setLoading(submitRejectBtn, true);
        fetch(`/api/inquiry/${assignmentID}/reject`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ reason })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Inquiry rejected successfully.', 'success');
                setTimeout(() => {
                    window.location.href = `/agency/assignedInquiries/${agencyID}`;
                }, 2000);
            } else {
                showAlert(data.message || 'Failed to reject inquiry. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.');
        })
        .finally(() => {
            setLoading(submitRejectBtn, false);
        });
    });
}

// Accept inquiry
if (acceptBtn) {
    acceptBtn.addEventListener('click', function () {
        if (!confirm('Are you sure you want to accept this inquiry?')) {
            return;
        }
        setLoading(acceptBtn, true);
        fetch(`/api/inquiry/${assignmentID}/accept`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Inquiry accepted successfully!', 'success');
                setTimeout(() => {
                    window.location.href = `/agency/assignedInquiries/${agencyID}`;
                }, 2000);
            } else {
                showAlert(data.message || 'Failed to accept inquiry. Please try again.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred. Please try again.');
        })
        .finally(() => {
            setLoading(acceptBtn, false);
        });
    });
}

// Character counter for rejection reason
if (rejectionTextarea) {
    rejectionTextarea.addEventListener('input', function() {
        const remaining = 255 - this.value.length;
        const small = rejectionGroup.querySelector('small');
        if (remaining < 0) {
            small.style.color = '#EF4444';
            small.textContent = `Exceeds limit by ${Math.abs(remaining)} characters`;
        } else {
            small.style.color = '#6B7280';
            small.textContent = `${remaining} characters remaining`;
        }
    });
}
</script>
@endsection