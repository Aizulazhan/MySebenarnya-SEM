{{-- filepath: c:\Users\mzpas\Documents\GitHub\MySebenarnya\resources\views\submissions\agencyInquiryHistory.blade.php --}}
@extends('layouts.agencylayout')

@section('content')
<div class="container py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center mb-3">
                <span class="fa-solid fa-clock-rotate-left fa-2x me-2 text-primary"></span>
                <h2 class="mb-0 fw-bold">Agency Inquiry History</h2>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form method="GET" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select name="status" class="form-select">
                                <option value="">All</option>
                                <option value="under investigation" {{ request('status') == 'under investigation' ? 'selected' : '' }}>Under Investigation</option>
                                <option value="verified as true" {{ request('status') == 'verified as true' ? 'selected' : '' }}>Verified as True</option>
                                <option value="identified as fake" {{ request('status') == 'identified as fake' ? 'selected' : '' }}>Identified as Fake</option>
                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Category</label>
                            <input type="text" name="category" class="form-control" value="{{ request('category') }}" placeholder="Category">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Date From</label>
                            <input type="date" name="from" class="form-control" value="{{ request('from') }}">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">Date To</label>
                            <input type="date" name="to" class="form-control" value="{{ request('to') }}">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button class="btn btn-primary w-100" type="submit">
                                <span class="fa-solid fa-filter"></span> Filter
                            </button>
                            <a href="{{ route('submissions.agencyInquiryHistory', $submissionId) }}" class="btn btn-outline-secondary w-100">
                                <span class="fa-solid fa-rotate-left"></span> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Status</th>
                            <th>Category</th>
                            <th>Status Changed At</th>
                            <th>Updated By</th>
                            <th>Update Details</th>
                            <th>Communication Log</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($histories as $history)
                            <tr>
                                <td>
                                    <span class="badge 
                                        @if($history->status == 'under investigation') bg-warning text-dark
                                        @elseif($history->status == 'verified as true') bg-success
                                        @elseif($history->status == 'identified as fake') bg-danger
                                        @elseif($history->status == 'rejected') bg-secondary
                                        @else bg-light text-dark
                                        @endif
                                    ">
                                        {{ ucfirst($history->status) }}
                                    </span>
                                </td>
                                <td>{{ $history->category }}</td>
                                <td>{{ \Carbon\Carbon::parse($history->statusChangedAt)->format('Y-m-d H:i') }}</td>
                                <td>
                                    @if($history->updatedBy)
                                        <span class="fa-solid fa-user"></span> {{ $history->updatedBy }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $history->updateDetails }}</td>
                                <td>{{ $history->communicationLog }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    <span class="fa-regular fa-folder-open fa-2x mb-2"></span><br>
                                    No inquiry history found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection