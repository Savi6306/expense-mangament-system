@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Change Password</h4>
        <a href="{{ route('admin.profile.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back to Profile
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update-password') }}">
        @csrf

        <div class="card">
            <div class="card-body">

                <div class="mb-3">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>New Password</label>
                    <input type="password" name="new_password" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Confirm New Password</label>
                    <input type="password" name="new_password_confirmation" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-key me-1"></i> Change Password
                </button>
                <a href="{{ route('admin.profile.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

            </div>
        </div>
    </form>

</div>
@endsection