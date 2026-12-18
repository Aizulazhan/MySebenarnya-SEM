@extends('layouts.userlayout')

@section('title', 'My Inquiries')

@section('content')
<style>
    .inquiry-list-container {
        background: #fff;
        border-radius: 1.25rem;
        margin: 2rem auto;
        max-width: 700px;
        min-height: 60vh;
        padding: 2rem 1.5rem;
        border: 1px solid #e5e7eb;
    }
    .inquiry-list-title {
        font-size: 1.25rem;
        font-weight: 700;
        margin-bottom: 1.2rem;
        color: #222;
    }
    .table-inquiry {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
        font-size: 1rem;
    }
    .table-inquiry th, .table-inquiry td {
        border: 1px solid #e5e7eb;
        padding: 0.65rem 0.7rem;
        text-align: left;
    }
    .table-inquiry th {
        background: #f8fafc;
        font-weight: 600;
        color: #222;
    }
    .btn-view {
        background: #008080;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 6px 18px;
        font-size: 0.95rem;
        font-weight: 500;
        transition: background 0.2s;
        text-decoration: none;
    }
    .btn-view:hover {
        background: #006666;
        color: #fff;
    }
</style>

<div class="inquiry-list-container">
    <div class="inquiry-list-title">My Inquiries</div>
    <table class="table-inquiry">
        <thead>
            <tr>
                <th>No</th>
                <th>Inquiry ID</th>
                <th>Title</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($inquiries as $i => $inquiry)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $inquiry->inquiryID }}</td>
                    <td>{{ $inquiry->title }}</td>
                    <td>
                        <a href="{{ route('userinquiry.status', ['inquiryID' => $inquiry->inquiryID]) }}" class="btn-view">View</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">No inquiries found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection