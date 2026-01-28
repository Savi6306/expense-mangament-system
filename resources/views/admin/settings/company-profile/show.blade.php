@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Company Profile</h4>
        <a href="{{ route('admin.settings.company-profile.edit') }}"
           class="btn btn-sm btn-primary">
            <i class="fa fa-edit"></i> Edit
        </a>
    </div>

    <div class="card">
        <div class="card-body">

            {{-- Company Info --}}
            <h6 class="text-muted mb-3">Company Information</h6>

            <p><strong>Company Name:</strong> {{ $profile->company_name ?? '-' }}</p>
            <p><strong>Tagline:</strong> {{ $profile->tagline ?? '-' }}</p>

            @if(!empty($profile->logo))
                <p><strong>Logo:</strong><br>
                    <img src="{{ asset('storage/'.$profile->logo) }}" height="70">
                </p>
            @endif

            <hr>

            {{-- Contact --}}
            <h6 class="text-muted mb-3">Contact Details</h6>

            <p><strong>Email:</strong> {{ $profile->email ?? '-' }}</p>
            <p><strong>Phone:</strong> {{ $profile->phone ?? '-' }}</p>
            <p><strong>Address:</strong> {{ $profile->address ?? '-' }}</p>

            <p>
                <strong>City:</strong> {{ $profile->city ?? '-' }},
                <strong>State:</strong> {{ $profile->state ?? '-' }},
                <strong>Country:</strong> {{ $profile->country ?? '-' }}
            </p>

            <hr>

            {{-- Currency --}}
            <h6 class="text-muted mb-3">System Settings</h6>

            <p>
                <strong>Currency:</strong>
                {{ $profile->currency_symbol ?? '₹' }}
                ({{ $profile->currency_code ?? 'INR' }})
            </p>

        </div>
    </div>

</div>
@endsection
