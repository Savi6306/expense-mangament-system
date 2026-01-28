@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Edit Profile</h4>
        <a href="{{ route('admin.profile.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Back to Profile
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-body">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Full Name</label>
                        <input type="text" name="name" class="form-control"
                               value="{{ old('name', $admin->name) }}" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $admin->email) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $admin->phone) }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Address</label>
                        <input type="text" name="address" class="form-control"
                               value="{{ old('address', $admin->address) }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Bio / Description</label>
                    <textarea name="bio" class="form-control" rows="3">{{ old('bio', $admin->bio) }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-1"></i> Update Profile
                </button>
                <a href="{{ route('admin.profile.index') }}" class="btn btn-outline-secondary">
                    Cancel
                </a>

            </div>
        </div>
    </form>

</div>
@endsection