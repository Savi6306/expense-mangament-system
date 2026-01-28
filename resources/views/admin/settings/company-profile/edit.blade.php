@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4">Edit Company Profile</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST"
          action="{{ route('admin.settings.company-profile.store') }}"
          enctype="multipart/form-data">
        @csrf

        <div class="card">
            <div class="card-body">

                {{-- Company Info --}}
                <h6 class="text-muted mb-3">Company Information</h6>

                <div class="mb-3">
                    <label>Company Name</label>
                    <input type="text" name="company_name" class="form-control"
                           value="{{ old('company_name', $profile->company_name ?? '') }}" required>
                </div>

                <div class="mb-3">
                    <label>Tagline</label>
                    <input type="text" name="tagline" class="form-control"
                           value="{{ old('tagline', $profile->tagline ?? '') }}">
                </div>

                <div class="mb-3">
                    <label>Company Logo</label>
                    <input type="file" name="logo" class="form-control">
                    @if(!empty($profile->logo))
                        <img src="{{ asset('storage/'.$profile->logo) }}"
                             height="60" class="mt-2">
                    @endif
                </div>

                <hr>

                {{-- Contact --}}
                <h6 class="text-muted mb-3">Contact Details</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control"
                               value="{{ old('email', $profile->email ?? '') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Phone</label>
                        <input type="text" name="phone" class="form-control"
                               value="{{ old('phone', $profile->phone ?? '') }}">
                    </div>
                </div>

                <div class="mb-3">
                    <label>Address</label>
                    <textarea name="address" class="form-control">{{ old('address', $profile->address ?? '') }}</textarea>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label>City</label>
                        <input type="text" name="city" class="form-control"
                               value="{{ old('city', $profile->city ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>State</label>
                        <input type="text" name="state" class="form-control"
                               value="{{ old('state', $profile->state ?? '') }}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label>Country</label>
                        <input type="text" name="country" class="form-control"
                               value="{{ old('country', $profile->country ?? '') }}">
                    </div>
                </div>

                <hr>

                {{-- Currency --}}
                <h6 class="text-muted mb-3">System Settings</h6>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Currency Symbol</label>
                        <input type="text" name="currency_symbol" class="form-control"
                               value="{{ old('currency_symbol', $profile->currency_symbol ?? '₹') }}">
                    </div>

                    <div class="col-md-6 mb-3">
                        <label>Currency Code</label>
                        <input type="text" name="currency_code" class="form-control"
                               value="{{ old('currency_code', $profile->currency_code ?? 'INR') }}">
                    </div>
                </div>

                <div class="text-end">
                    <button class="btn btn-primary">
                        Save Changes
                    </button>
                </div>

            </div>
        </div>
    </form>
</div>
@endsection
