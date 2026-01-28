@extends('manager.layout.app')

@section('content')
<div class="container py-4">

    <h4 class="fw-bold mb-3">Edit Employee</h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('manager.employees.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $employee->name) }}">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $employee->email) }}">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Password <small class="text-muted">(Leave blank to keep same)</small>
                    </label>
                    <input type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <a href="{{ route('manager.employees.index') }}" class="btn btn-secondary me-2">
                        Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        Update Employee
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>
@endsection
