@extends('admin.layout.app')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4>Admin Profile</h4>
        <a href="{{ route('admin.profile.edit') }}"
           class="btn btn-primary btn-sm">
            <i class="fa fa-edit"></i> Edit Profile
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        <!-- Left Column - Profile Info -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Profile Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Name</label>
                            <p class="mb-0 fw-medium">{{ $admin->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Email</label>
                            <p class="mb-0 fw-medium">{{ $admin->email }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Role</label>
                            <p class="mb-0 fw-medium">{{ $admin->role->name ?? 'Admin' }}</p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Phone</label>
                            <p class="mb-0 fw-medium">{{ $admin->phone ?? 'Not set' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="text-muted">Last Login</label>
                            <p class="mb-0 fw-medium">
                                @if($admin->last_login_at)
                                    {{ \Carbon\Carbon::parse($admin->last_login_at)->format('d M, Y h:i A') }}
                                @else
                                    N/A
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted">Account Created</label>
                            <p class="mb-0 fw-medium">
                                {{ \Carbon\Carbon::parse($admin->created_at)->format('d M, Y') }}
                            </p>
                        </div>
                    </div>

                    @if($admin->address)
                    <div class="mb-3">
                        <label class="text-muted">Address</label>
                        <p class="mb-0 fw-medium">{{ $admin->address }}</p>
                    </div>
                    @endif

                    @if($admin->bio)
                    <div class="mb-3">
                        <label class="text-muted">Bio</label>
                        <p class="mb-0 fw-medium">{{ $admin->bio }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Activity</h5>
                </div>
                <div class="card-body">
                    @if($activities->count() > 0)
                        <div class="timeline">
                            @foreach($activities as $activity)
                            <div class="timeline-item mb-3">
                                <div class="timeline-marker"></div>
                                <div class="timeline-content">
                                    <small class="text-muted">{{ $activity->created_at->format('d M, Y h:i A') }}</small>
                                    <div class="small">{{ $activity->description }}</div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center text-muted py-3">
                            <i class="fas fa-clock fa-2x mb-2"></i>
                            <p class="mb-0">No recent activity</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column - Avatar & Quick Actions -->
        <div class="col-md-4">
            <!-- Profile Photo -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Profile Photo</h5>
                </div>
                <div class="card-body text-center">
                    @if($admin->avatar)
                        <img src="{{ Storage::url($admin->avatar) }}" 
                             class="rounded-circle mb-3" 
                             width="150" 
                             height="150"
                             alt="{{ $admin->name }}">
                    @else
                        <div class="avatar-circle-lg bg-primary mb-3 mx-auto">
                            <span class="avatar-text-lg">{{ substr($admin->name, 0, 1) }}</span>
                        </div>
                    @endif
                    
                    <form action="{{ route('admin.profile.avatar') }}" 
                          method="POST" 
                          enctype="multipart/form-data"
                          class="mb-3">
                        @csrf
                        <input type="file" name="avatar" class="form-control mb-2" accept="image/*">
                        <button type="submit" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-upload me-1"></i> Update Photo
                        </button>
                    </form>
                    
                    @if($admin->avatar)
                    <form action="{{ route('admin.profile.avatar.remove') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                            <i class="fas fa-trash me-1"></i> Remove Photo
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.profile.edit') }}" class="btn btn-primary">
                            <i class="fas fa-edit me-2"></i>Edit Profile
                        </a>
                        <a href="{{ route('admin.profile.change-password') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-key me-2"></i>Change Password
                        </a>
                       
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<style>
.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background-color: #6c757d;
}

.timeline-content {
    padding-bottom: 10px;
    border-bottom: 1px solid #eee;
}

.timeline-item:last-child .timeline-content {
    border-bottom: none;
}

.avatar-circle-lg {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
}

.avatar-text-lg {
    font-size: 3rem;
}
</style>
@endsection