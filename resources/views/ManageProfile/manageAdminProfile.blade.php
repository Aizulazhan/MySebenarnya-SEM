@extends('layouts.adminlayout')

@php
    $title = 'Mysebenarnya';
@endphp

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Administrator Profile Management</h4>
            <a style="color: white; background-color: #6495ED; border-color: #7393B3;" href="{{ route('register.admin.form') }}" class="btn btn-light">
                <i></i> Add New Admin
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
                            <th style="width:20%;">Name</th>
                            <th style="width:20%;">Department</th>
                            <th style="width:20%;">Position</th>
                            <th style="width:20%;">Email</th>
                            <th style="width:10.4%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($admins as $admin)
                        <tr>
                            <!-- Update form: Each row is a separate form for updating the admin details -->
                            <form method="POST" action="{{ route('update.admin', ['id' => $admin->getKey()]) }}">
                                @csrf
                                <td style="padding-top: 15px; text-align: center;">{{ $loop->iteration }}</td>
                                <td>
                                    <input type="text" name="username" value="{{ $admin->username }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="text" name="department" value="{{ $admin->department }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="text" name="position" value="{{ $admin->position }}" class="form-control" required>
                                </td>
                                <td>
                                    <input type="email" name="email" value="{{ $admin->email }}" class="form-control" required>
                                </td>
                                <td>
                                    <button style="margin-top:2.5px;" type="submit" class="btn btn-sm btn-success" title="Save">
                                        <i class="fa-solid fa-check"></i>
                                    </button>
                            </form>
                                    <!-- Delete form is placed as a sibling inside the same cell -->
                                    <form method="POST" action="{{ route('delete.admin', ['id' => $admin->getKey()]) }}" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button style="margin-top:2.5px;" type="submit" class="btn btn-sm btn-danger" title="Delete"
                                                onclick="return confirm('Are you sure you want to delete this admin account?');">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                    <a style="margin-top: 2.5px; background-color:rgb(0, 71, 171) !important; border-color: #0047AB !important;" href="{{ route('notify.admin', ['id' => $admin->getKey()]) }}" target="_blank" class="btn btn-sm btn-success" title="Notify">
                                        <i class="fa-solid fa-bell"></i>
                                    </a>
                                </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">No admin accounts found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if(method_exists($admins, 'links'))
                <div class="mt-3">
                    {{ $admins->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
