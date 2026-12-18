@extends('layouts.adminlayout')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">New Submission List</h2>
    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th class="fw-bold">ID</th>
                    <th class="fw-bold">Category</th>
                    <th class="fw-bold">Service Type</th>
                    <th class="fw-bold">Platform</th>
                    <th class="fw-bold">Status</th>
                    <th class="fw-bold">Action</th>
                </tr>
            </thead>
            <tbody>
            @foreach($submissions as $submission)
                @if(strtolower($submission->status) === 'pending')
                <tr>
                    <td>{{ $submission->id }}</td>
                     <td>{{ $submission->category_id ?? '-' }}</td>
                        <td>{{ $submission->service_type_id ?? '-' }}</td>
                        <td>{{ $submission->platform_id ?? '-' }}</td>
                    <td>{{ ucfirst($submission->status) }}</td>
                    <td>

                        <a href="{{ route('adminView', ['id' => $submission->id, 'source' => 'inquiry']) }}" class="btn btn-outline-info btn-sm ms-1">View</a> <!-- This links to adminView.blade.php -->
                    </td>
                </tr>
                @endif
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

