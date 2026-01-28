@extends('manager.layout.app')

@section('content')
<div class="container-fluid py-4">

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold text-gray-800 mb-1">My Profile</h1>
            <p class="text-muted mb-0">Update your personal information and account settings</p>
        </div>
        <div>
            <span class="badge bg-primary">{{ auth()->guard('manager')->user()->role ?? 'Manager' }}</span>
        </div>
    </div>

    <div class="row">
        <!-- Left Column - Profile Info -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <!-- Profile Picture -->
                    <div class="mb-4">
                        <div class="avatar-xxl position-relative d-inline-block">
                            @if($manager->profile_image)
                                <img src="{{ asset('storage/' . $manager->profile_image) }}" 
                                     alt="{{ $manager->name }}" 
                                     class="rounded-circle border" 
                                     width="120" height="120">
                            @else
                                <div class="avatar-title bg-primary bg-opacity-10 text-primary rounded-circle display-4">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            @endif
                            <button class="btn btn-sm btn-primary position-absolute bottom-0 end-0 rounded-circle"
                                    data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                                <i class="fas fa-camera"></i>
                            </button>
                        </div>
                    </div>

                    <h4 class="mb-1">{{ $manager->name }}</h4>
                    <p class="text-muted mb-3">{{ $manager->email }}</p>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#uploadPhotoModal">
                            <i class="fas fa-camera me-2"></i> Change Photo
                        </button>
                    </div>

                    <hr class="my-4">

                    <!-- Account Info -->
                    <div class="text-start">
                        <h6 class="text-muted text-uppercase small mb-3">Account Information</h6>
                        <div class="mb-2">
                            <span class="text-muted">Role:</span>
                            <span class="fw-semibold ms-2">{{ $manager->role ?? 'Manager' }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted">Status:</span>
                            <span class="badge bg-success ms-2">Active</span>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted">Member Since:</span>
                            <span class="fw-semibold ms-2">{{ $manager->created_at->format('d M, Y') }}</span>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted">Last Login:</span>
                            <span class="fw-semibold ms-2">{{ $manager->last_login_at ? $manager->last_login_at->diffForHumans() : 'Never' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column - Edit Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit text-primary me-2"></i>
                        Personal Information
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Please fix the following errors:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <form action="{{ route('manager.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" 
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $manager->name) }}" 
                                       required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $manager->email) }}" 
                                       required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="tel" name="phone" 
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', $manager->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department</label>
                                <input type="text" name="department" 
                                       class="form-control @error('department') is-invalid @enderror"
                                       value="{{ old('department', $manager->department) }}">
                                @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Bio / About</label>
                            <textarea name="bio" rows="3" 
                                      class="form-control @error('bio') is-invalid @enderror"
                                      placeholder="Tell us about yourself...">{{ old('bio', $manager->bio) }}</textarea>
                            @error('bio')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">
                            <i class="fas fa-lock text-warning me-2"></i>
                            Change Password
                            <small class="text-muted fw-normal">(Leave blank to keep current password)</small>
                        </h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Current Password</label>
                                <input type="password" name="current_password" 
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       placeholder="Enter current password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" name="password" 
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Enter new password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="password_confirmation" 
                                       class="form-control"
                                       placeholder="Confirm new password">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mt-4">
                            <div>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Last updated: {{ $manager->updated_at->diffForHumans() }}
                                </small>
                            </div>
                            <div>
                                <button type="button" class="btn btn-secondary" onclick="window.history.back()">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Security Settings Card -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-shield-alt text-danger me-2"></i>
                        Security Settings
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-semibold">Two-Factor Authentication</h6>
                            <p class="text-muted small mb-3">Add an extra layer of security to your account</p>
                            <button class="btn btn-outline-primary btn-sm" disabled>
                                <i class="fas fa-mobile-alt me-2"></i> Enable 2FA
                            </button>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <h6 class="fw-semibold">Login Sessions</h6>
                            <p class="text-muted small mb-3">Manage your active login sessions</p>
                            <button class="btn btn-outline-info btn-sm" disabled>
                                <i class="fas fa-desktop me-2"></i> View Sessions
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<!-- Upload Photo Modal -->
<div class="modal fade" id="uploadPhotoModal" tabindex="-1" aria-labelledby="uploadPhotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <form action="{{ route('manager.profile.update-photo') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title" id="uploadPhotoModalLabel">Update Profile Photo</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="text-center mb-3">
                        <div class="avatar-xxl d-inline-block mb-3">
                            @if($manager->profile_image)
                                <img src="{{ asset('storage/' . $manager->profile_image) }}" 
                                     alt="{{ $manager->name }}" 
                                     class="rounded-circle border" 
                                     width="100" height="100" id="photoPreview">
                            @else
                                <div class="avatar-title bg-primary bg-opacity-10 text-primary rounded-circle display-4" id="photoPreview">
                                    <i class="fas fa-user-tie"></i>
                                </div>
                            @endif
                        </div>
                        
                        <input type="file" name="profile_image" 
                               class="form-control @error('profile_image') is-invalid @enderror" 
                               accept="image/*" 
                               id="profileImageInput">
                        
                        @error('profile_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <small class="text-muted d-block mt-2">Recommended: Square image, max 2MB</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Upload Photo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Inline Script for Preview Function -->
<script>
    function previewImage(input) {
        const preview = document.getElementById('photoPreview');
        const file = input.files[0];
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="rounded-circle border" width="100" height="100">`;
        }
        
        if (file) {
            reader.readAsDataURL(file);
        }
    }
</script>

@endsection

@push('scripts')
<script>
    // DOM load hone ke baad event listener add karein
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.getElementById('profileImageInput');
        if (input) {
            input.addEventListener('change', function() {
                previewImage(this);
            });
        }
    });
</script>
@endpush