@extends('layouts.adminlayout')

@php
    $title = 'Manage Agency Accounts';
@endphp

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Agency Profile Management</h4>
            <a style="color: white; background-color: #6495ED; border-color: #7393B3;" href="{{ route('register.agency.form') }}" class="btn btn-light">
                <i></i> Add New Agency
            </a>
        </div>
        <div class="card-body">

            @if(session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th style="width:5%; text-align: center;">#</th>
                            <th style="width:20%;">Username</th>
                            <th style="width:20%;">Jurisdiction</th>
                            <th style="width:20%;">Agency Type</th>
                            <th style="width:20%;">Email</th>
                            <th style="width:10.4%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($agencies as $agency)
                        <tr>
                            <!-- Update form: Each row is wrapped in a form for updating the agency details -->
                            <form method="POST" action="{{ route('update.agency', ['id' => $agency->getKey()]) }}">
                                @csrf
                                <td style="padding-top: 15px; text-align: center;">{{ $loop->iteration }}</td>
                                <td>
                                    <input type="text" name="username" value="{{ $agency->username }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="text" name="jurisdiction" value="{{ $agency->jurisdiction }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="text" name="agencyType" value="{{ $agency->agencyType }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="email" name="email" value="{{ $agency->email }}" class="form-control" required>
                                </td>
                                <td>
                                    <button style="margin-top:2.5px;" type="submit" class="btn btn-sm btn-success" title="Save">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                            </form>
                                    <!-- Delete form is placed as a sibling inside the same cell -->
                                    <form method="POST" action="{{ route('delete.agency', ['id' => $agency->getKey()]) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button style="margin-top:2.5px;" type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this agency account?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                    <a style="margin-top: 2.5px; background-color:rgb(0, 71, 171) !important; border-color: #0047AB !important;" href="{{ route('notify.agency', ['id' => $agency->getKey()]) }}" target="_blank" class="btn btn-sm btn-success" title="Notify">
                                        <i class="fa-solid fa-bell"></i>
                                    </a>
                                </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No agency accounts found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($agencies, 'links'))
                <div class="mt-3">
                    {{ $agencies->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
