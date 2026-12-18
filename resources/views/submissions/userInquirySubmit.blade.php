{{-- resources/views/submissions/userInquirySubmit.blade.php --}}
@extends('layouts.userlayout')

@section('title', 'New Submission - MySebenarnya')

@section('page-styles')
<style>
.fixed-next-btn-footer {
    position: fixed;
    bottom: 0;
    left: 0;
    right: 0;
    background: rgba(255,255,255,0.95);
    border-top: 1px solid #e9ecef;
    z-index: 2000;
    padding: 0.75rem 1.2rem; /* Reduced padding for a less tall footer */
    box-shadow: 0 -2px 24px rgba(26,127,122,0.10);
    backdrop-filter: blur(4px);
    animation: fadeInFooter 0.5s;
}
@keyframes fadeInFooter {
    from { opacity: 0; transform: translateY(30px);}
    to { opacity: 1; transform: translateY(0);}
}

@media (min-width: 992px) {
    .fixed-next-btn-footer {
        left: 260px; /* match sidebar width */
    }
}

@media (max-width: 991.98px) {
    .fixed-next-btn-footer {
        left: 0;
        padding: 0.75rem 1rem;
    }
}

/* Remove .btn-next custom style */
.btn-next {
    background: linear-gradient(90deg, #008080 60%, #1a7f7a 100%);
    color: #fff;
    border: none;
    font-size: 1.15rem;
    font-weight: 600;
    padding: 0.65rem 2rem;
    border-radius: 2rem;
    box-shadow: 0 2px 12px rgba(26,127,122,0.10);
    transition: background 0.2s, color 0.2s, box-shadow 0.2s;
    letter-spacing: 0.01em;
}
.btn-next:hover, .btn-next:focus {
    background: linear-gradient(90deg, #1a7f7a 60%, #008080 100%);
    color: #fff;
    box-shadow: 0 4px 24px rgba(26,127,122,0.16);
}
*/
.content-wrapper {
    padding-bottom: -100px; /* Reduce bottom padding to match new footer height */
}

/* Card polish */
.card {
    border: none;
    border-radius: 2rem;
    background: rgba(255,255,255,0.85);
    box-shadow: 0 8px 48px 0 rgba(26,127,122,0.10);
    transition: box-shadow 0.3s;
    backdrop-filter: blur(2px);
}
.card:hover {
    box-shadow: 0 16px 64px 0 rgba(26,127,122,0.16);
}
.card-header {
    border-radius: 2rem 2rem 0 0;
    background: linear-gradient(90deg, #008080 60%, #1a7f7a 100%);
    color: #fff;
    font-weight: 700;
    font-size: 1.35rem;
    letter-spacing: 0.02em;
    box-shadow: 0 2px 12px rgba(26,127,122,0.08);
    padding: 1.5rem 2.25rem;
    margin-bottom: 0;
    border: none;
}
.card-body {
    padding: 2.5rem 2.25rem 2rem 2.25rem;
}
</style>
@endsection

@section('content')
<div class="container-fluid" style="background: linear-gradient(90deg, #f8fafc 60%, #e0f7fa 100%); min-height: 100vh;">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-7">
            <div class="card shadow-lg border-0 rounded-4 mt-4 mb-5" style="background: #fff;">
                <div class="card-body p-4 p-md-5">
                    <div class="mb-4">
                        <h2 class="fw-bold mb-2 text-teal-800" style="color: #1a7f7a;">
                            <i class="fas fa-file-alt me-2"></i>Submission Details
                        </h2>
                        <p class="text-muted mb-4" style="font-size: 1.1rem;">
                            Please fill in the details below to submit your report to MCMC. All fields marked with <span class="text-danger">*</span> are required.
                        </p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form id="submission-form" action="{{ route('submissions.store') }}" method="POST" autocomplete="off">
                        @csrf
                        <input type="hidden" name="step" value="1">

                        <div class="mb-4">
                            <!-- Type of Service -->
                            <div class="mb-4">
                                <label for="type_of_service" class="form-label fw-semibold">
                                    <i class="fas fa-network-wired me-1 text-teal-800" style="color: #1a7f7a;"></i>
                                    Type of Service <span class="text-danger">*</span>
                                </label>
                                <select name="type_of_service" id="type_of_service" 
                                        class="form-select form-select-lg @error('type_of_service') is-invalid @enderror shadow-sm rounded-3"
                                        style="max-width: 100%;" required>
                                    <option value="" disabled {{ old('type_of_service') == '' ? 'selected' : '' }}>Choose Type of Service</option>
                                    @forelse($serviceTypes as $serviceType)
                                        <option value="{{ $serviceType->name }}" {{ old('type_of_service') == $serviceType->name ? 'selected' : '' }}>
                                            {{ $serviceType->name }}
                                        </option>
                                    @empty
                                        <option value="Internet Service Provider">Internet Service Provider</option>
                                        <option value="Mobile Network Operator">Mobile Network Operator</option>
                                        <option value="Content Service Provider">Content Service Provider</option>
                                        <option value="Broadcasting Service">Broadcasting Service</option>
                                    @endforelse
                                </select>
                                @error('type_of_service')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Category -->
                            <div class="mb-4">
                                <label for="category" class="form-label fw-semibold">
                                    <i class="fas fa-list-alt me-1 text-teal-800" style="color: #1a7f7a;"></i>
                                    Category <span class="text-danger">*</span>
                                </label>
                                <select name="category" id="category" 
                                        class="form-select form-select-lg @error('category') is-invalid @enderror shadow-sm rounded-3"
                                        style="max-width: 100%;" required>
                                    <option value="" disabled {{ old('category') == '' ? 'selected' : '' }}>Choose Category</option>
                                    @forelse($categories as $category)
                                        <option value="{{ $category->name }}" {{ old('category') == $category->name ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @empty
                                        <option value="Technical Issues">Technical Issues</option>
                                        <option value="Service Quality">Service Quality</option>
                                        <option value="Billing Dispute">Billing Dispute</option>
                                        <option value="Content Violation">Content Violation</option>
                                        <option value="Privacy Concern">Privacy Concern</option>
                                    @endforelse
                                </select>
                                @error('category')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Platform -->
                            <div class="mb-4">
                                <label for="platform" class="form-label fw-semibold">
                                    <i class="fas fa-globe me-1 text-teal-800" style="color: #1a7f7a;"></i>
                                    Platform <span class="text-danger">*</span>
                                </label>
                                <select name="platform" id="platform" 
                                        class="form-select form-select-lg @error('platform') is-invalid @enderror shadow-sm rounded-3"
                                        style="max-width: 100%;" required>
                                    <option value="" disabled {{ old('platform') == '' ? 'selected' : '' }}>Choose Platform</option>
                                    @forelse($platforms as $platform)
                                        <option value="{{ $platform->name }}" {{ old('platform') == $platform->name ? 'selected' : '' }}>
                                            {{ $platform->name }}
                                        </option>
                                    @empty
                                        <option value="Facebook">Facebook</option>
                                        <option value="Instagram">Instagram</option>
                                        <option value="Twitter/X">Twitter/X</option>
                                        <option value="TikTok">TikTok</option>
                                        <option value="YouTube">YouTube</option>
                                        <option value="WhatsApp">WhatsApp</option>
                                        <option value="Telegram">Telegram</option>
                                        <option value="Other">Other</option>
                                    @endforelse
                                </select>
                                @error('platform')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Required Field Indicator -->
                        <div class="d-flex align-items-center text-muted small mb-4">
                            <span class="text-danger me-1">*</span>
                            <span>Required fields</span>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary btn-lg">
                                Next <i class="fas fa-arrow-right ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('fixed-footer')
<!-- Removed fixed footer, button is now inside the details box -->
@endsection

@section('scripts')
<script>
    // Add dynamic loading for dependent dropdowns if needed
    document.getElementById('type_of_service').addEventListener('change', function() {
        // You can add AJAX calls here to load categories based on service type
        console.log('Service type changed:', this.value);
    });

    document.getElementById('category').addEventListener('change', function() {
        // You can add AJAX calls here to load platforms based on category
        console.log('Category changed:', this.value);
    });

    // Form validation
    document.getElementById('submission-form').addEventListener('submit', function(e) {
        const requiredFields = ['type_of_service', 'category', 'platform'];
        let isValid = true;

        requiredFields.forEach(function(fieldName) {
            const field = document.getElementById(fieldName);
            if (!field.value) {
                field.classList.add('is-invalid');
                isValid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });

        if (!isValid) {
            e.preventDefault();
            alert('Please fill in all required fields.');
        }
    });
</script>
@endsection