@extends('admin.layout.app')

@section('page-title', 'Edit Department')
@section('page-subtitle', 'Update department details')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Section -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title">Edit Department</h2>
                    <p class="page-subtitle text-muted mb-0">Update existing department information</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary me-2">
                        <i class="fas fa-arrow-left me-2"></i> Back to List
                    </a>
                    <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        <i class="fas fa-trash me-2"></i> Delete
                    </button>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row">
                    <!-- Form Section -->
                    <div class="col-lg-8">
                        <form method="POST" action="{{ route('admin.departments.update', $department->id) }}" id="departmentForm">
                            @csrf
                            @method('PUT')
                            
                            <!-- Progress Steps -->
                            <div class="steps mb-5">
                                <div class="step-progress">
                                    <div class="progress" style="height: 4px;">
                                        <div class="progress-bar" style="width: 33%"></div>
                                    </div>
                                    <div class="step-indicators d-flex justify-content-between">
                                        <div class="step active">
                                            <div class="step-icon">
                                                <i class="fas fa-info-circle"></i>
                                            </div>
                                            <span class="step-label">Basic Info</span>
                                        </div>
                                        <div class="step">
                                            <div class="step-icon">
                                                <i class="fas fa-users"></i>
                                            </div>
                                            <span class="step-label">Team Setup</span>
                                        </div>
                                        <div class="step">
                                            <div class="step-icon">
                                                <i class="fas fa-cog"></i>
                                            </div>
                                            <span class="step-label">Settings</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Basic Information Section -->
                            <div class="form-section mb-4">
                                <h5 class="section-title mb-4">
                                    <i class="fas fa-info-circle text-primary me-2"></i>
                                    Basic Information
                                </h5>
                                
                                <div class="mb-4">
                                    <label class="form-label">
                                        <span class="fw-semibold">Department Name</span>
                                        <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-building text-muted"></i>
                                        </span>
                                        <input type="text" 
                                               name="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', $department->name) }}"
                                               placeholder="e.g., Human Resources, Information Technology"
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Enter the official name of the department</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Department Code</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-hashtag text-muted"></i>
                                        </span>
                                        <input type="text" 
                                               name="code" 
                                               class="form-control @error('code') is-invalid @enderror" 
                                               value="{{ old('code', $department->code ?? '') }}"
                                               placeholder="e.g., HR, IT, FIN"
                                               maxlength="10"
                                               id="codeInput">
                                        <button type="button" class="btn btn-outline-secondary" id="generateCode">
                                            Generate
                                        </button>
                                        @error('code')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Unique identifier for the department (auto-generate or enter manually)</small>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Description</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light align-items-start">
                                            <i class="fas fa-align-left text-muted mt-1"></i>
                                        </span>
                                        <textarea name="description" 
                                                  class="form-control @error('description') is-invalid @enderror" 
                                                  rows="4"
                                                  placeholder="Describe the department's purpose, responsibilities, and scope"
                                                  id="descriptionInput">{{ old('description', $department->description) }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="form-text text-muted">Provide a detailed description of the department</small>
                                        <small class="form-text text-muted"><span id="charCount">{{ strlen(old('description', $department->description)) }}</span>/500 characters</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Department Settings Section -->
                            <div class="form-section mb-4">
                                <h5 class="section-title mb-4">
                                    <i class="fas fa-cog text-primary me-2"></i>
                                    Department Settings
                                </h5>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Parent Department</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-sitemap text-muted"></i>
                                            </span>
                                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror" id="parentSelect">
                                                <option value="">No Parent (Top Level)</option>
                                                @foreach($parentDepartments as $parent)
                                                    @if($parent->id != $department->id) {{-- Exclude current department --}}
                                                        <option value="{{ $parent->id }}" 
                                                                {{ old('parent_id', $department->parent_id) == $parent->id ? 'selected' : '' }}
                                                                data-color="{{ $parent->color ?? '#3498db' }}"
                                                                data-icon="{{ $parent->icon ?? 'fa-building' }}">
                                                            {{ $parent->name }}
                                                            @if($parent->code)
                                                                ({{ $parent->code }})
                                                            @endif
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                            @error('parent_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">Select parent department for hierarchy</small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Department Head</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-user-tie text-muted"></i>
                                            </span>
                                            <select name="head_id" class="form-select @error('head_id') is-invalid @enderror" id="headSelect">
                                                <option value="">Select Department Head</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" 
                                                            {{ old('head_id', $department->head_id) == $user->id ? 'selected' : '' }}
                                                            data-avatar="{{ $user->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=random' }}">
                                                        {{ $user->name }}
                                                        @if($user->designation)
                                                            ({{ $user->designation }})
                                                        @endif
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('head_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">Select who will lead this department</small>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Status</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-circle text-muted"></i>
                                            </span>
                                            <select name="status" class="form-select @error('status') is-invalid @enderror" id="statusSelect">
                                                <option value="active" {{ old('status', $department->status ?? 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status', $department->status ?? 'active') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="planned" {{ old('status', $department->status ?? 'active') == 'planned' ? 'selected' : '' }}>Planned</option>
                                            </select>
                                            @error('status')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">Set department status</small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Department Color</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light border-end-0">
                                                <i class="fas fa-palette text-muted"></i>
                                            </span>
                                            <input type="color" 
                                                   name="color" 
                                                   class="form-control form-control-color @error('color') is-invalid @enderror" 
                                                   value="{{ old('color', $department->color ?? '#3498db') }}"
                                                   title="Choose department color"
                                                   id="colorInput">
                                            @error('color')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <small class="form-text text-muted">Choose a color for department identification</small>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Department Icon</label>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="input-group mb-2">
                                                <span class="input-group-text bg-light border-end-0">
                                                    <i class="fas fa-icons text-muted"></i>
                                                </span>
                                                <select class="form-select @error('icon') is-invalid @enderror" id="iconSelect">
                                                    <option value="fa-building" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-building' ? 'selected' : '' }}>Building</option>
                                                    <option value="fa-users" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-users' ? 'selected' : '' }}>Users</option>
                                                    <option value="fa-laptop-code" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-laptop-code' ? 'selected' : '' }}>Code</option>
                                                    <option value="fa-chart-line" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-chart-line' ? 'selected' : '' }}>Chart</option>
                                                    <option value="fa-handshake" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-handshake' ? 'selected' : '' }}>Handshake</option>
                                                    <option value="fa-bullhorn" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-bullhorn' ? 'selected' : '' }}>Bullhorn</option>
                                                    <option value="fa-calculator" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-calculator' ? 'selected' : '' }}>Calculator</option>
                                                    <option value="fa-heart" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-heart' ? 'selected' : '' }}>Heart</option>
                                                    <option value="fa-medkit" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-medkit' ? 'selected' : '' }}>Medical</option>
                                                    <option value="fa-graduation-cap" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-graduation-cap' ? 'selected' : '' }}>Education</option>
                                                    <option value="fa-truck" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-truck' ? 'selected' : '' }}>Logistics</option>
                                                    <option value="fa-shopping-cart" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-shopping-cart' ? 'selected' : '' }}>Sales</option>
                                                    <option value="fa-flask" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-flask' ? 'selected' : '' }}>Research</option>
                                                    <option value="fa-shield-alt" {{ old('icon', $department->icon ?? 'fa-building') == 'fa-shield-alt' ? 'selected' : '' }}>Security</option>
                                                </select>
                                                @error('icon')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="icon-preview d-flex align-items-center justify-content-center border rounded p-3">
                                                <i class="fas {{ old('icon', $department->icon ?? 'fa-building') }} fa-2x" id="iconPreview" style="color: {{ old('color', $department->color ?? '#3498db') }}"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="icon" id="selectedIcon" value="{{ old('icon', $department->icon ?? 'fa-building') }}">
                                    <small class="form-text text-muted">Select an icon to represent the department</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Display Order</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0">
                                            <i class="fas fa-sort-numeric-up text-muted"></i>
                                        </span>
                                        <input type="number" 
                                               name="order" 
                                               class="form-control @error('order') is-invalid @enderror" 
                                               value="{{ old('order', $department->order ?? 0) }}"
                                               min="0"
                                               max="999"
                                               id="orderInput">
                                        @error('order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">Set display order (lower numbers appear first)</small>
                                </div>
                            </div>

                            <!-- Form Actions -->
                            <div class="form-actions mt-5 pt-4 border-top">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i> Cancel
                                    </a>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-light" id="resetForm">
                                            <i class="fas fa-redo me-2"></i> Reset Changes
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-save me-2"></i> Update Department
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Sidebar Information -->
                    <div class="col-lg-4">
                        <div class="sticky-top" style="top: 20px;">
                            <!-- Department Information -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0">
                                        <i class="fas fa-building text-primary me-2"></i>
                                        Current Department
                                    </h6>
                                    <span class="badge bg-{{ $department->status == 'active' ? 'success' : ($department->status == 'inactive' ? 'secondary' : 'info') }}" id="currentStatusBadge">
                                        {{ ucfirst($department->status ?? 'active') }}
                                    </span>
                                </div>
                                <div class="card-body">
                                    <div class="department-info mb-3">
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="department-icon me-3" id="currentDeptIcon" style="background-color: {{ $department->color ? $department->color . '20' : '#3498db20' }};">
                                                <i class="fas {{ $department->icon ?? 'fa-building' }}" id="currentDeptIconImg" style="color: {{ $department->color ?? '#3498db' }}"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-0" id="currentDeptName">{{ $department->name }}</h5>
                                                <small class="text-muted">Last updated: {{ $department->updated_at->format('M d, Y') }}</small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Department ID</small>
                                                <strong>DEPT{{ str_pad($department->id, 3, '0', STR_PAD_LEFT) }}</strong>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Created</small>
                                                <strong>{{ $department->created_at->format('M d, Y') }}</strong>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Employees</small>
                                                <strong>{{ $department->employees_count ?? 0 }}</strong>
                                            </div>
                                            <div class="col-6 mb-2">
                                                <small class="text-muted d-block">Child Depts</small>
                                                <strong>{{ $department->children_count ?? 0 }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="border-top pt-3">
                                        <h6 class="small fw-semibold mb-2">Quick Stats</h6>
                                        <div class="row text-center">
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h5 class="mb-0 text-primary" id="statEmployees">{{ $department->employees_count ?? 0 }}</h5>
                                                    <small class="text-muted">Employees</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h5 class="mb-0 text-success" id="statChildren">{{ $department->children_count ?? 0 }}</h5>
                                                    <small class="text-muted">Child Depts</small>
                                                </div>
                                            </div>
                                            <div class="col-4">
                                                <div class="border rounded p-2">
                                                    <h5 class="mb-0 text-warning">{{ $department->created_at->diffInDays(now()) }}</h5>
                                                    <small class="text-muted">Days Active</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Activity -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-history text-secondary me-2"></i>
                                        Recent Activity
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="timeline">
                                        @if($recentDepartments->count() > 0)
                                            @foreach($recentDepartments as $recent)
                                                @if($recent->id != $department->id)
                                                    <div class="timeline-item">
                                                        <div class="timeline-marker" style="background-color: {{ $recent->color ?? '#3498db' }}"></div>
                                                        <div class="timeline-content">
                                                            <small class="text-muted">{{ $recent->updated_at->diffForHumans() }}</small>
                                                            <p class="mb-0 small">{{ $recent->name }} updated</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @else
                                            <div class="text-center py-2">
                                                <small class="text-muted">No recent activity</small>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-bolt text-warning me-2"></i>
                                        Quick Actions
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-outline-info btn-sm text-start">
                                            <i class="fas fa-eye me-2"></i> View Details
                                        </a>
                                        <a href="{{ route('admin.departments.create', ['parent_id' => $department->id]) }}" class="btn btn-outline-primary btn-sm text-start">
                                            <i class="fas fa-plus me-2"></i> Add Child Department
                                        </a>
                                        <button type="button" class="btn btn-outline-success btn-sm text-start" data-bs-toggle="modal" data-bs-target="#duplicateModal">
                                            <i class="fas fa-clone me-2"></i> Duplicate Department
                                        </button>
                                        <a href="{{ route('admin.departments.export') }}?department_id={{ $department->id }}" class="btn btn-outline-secondary btn-sm text-start">
                                            <i class="fas fa-file-export me-2"></i> Export Data
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Delete Department
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Warning:</strong> This action cannot be undone.
                </div>
                <p>Are you sure you want to delete the department <strong>"{{ $department->name }}"</strong>?</p>
                
                @if($department->employees_count > 0)
                    <div class="alert alert-danger small">
                        <i class="fas fa-users me-2"></i>
                        This department has {{ $department->employees_count }} employees. They need to be reassigned before deletion.
                    </div>
                @endif
                
                @if($department->children_count > 0)
                    <div class="alert alert-danger small">
                        <i class="fas fa-code-branch me-2"></i>
                        This department has {{ $department->children_count }} child departments. They need to be reassigned before deletion.
                    </div>
                @endif
                
                <p class="text-muted small mb-0">
                    @if($department->employees_count == 0 && $department->children_count == 0)
                        All associated data will be permanently removed.
                    @else
                        Department cannot be deleted until employees and child departments are reassigned.
                    @endif
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                @if($department->employees_count == 0 && $department->children_count == 0)
                    <form method="POST" action="{{ route('admin.departments.destroy', $department->id) }}" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i> Delete Department
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-danger" disabled>
                        <i class="fas fa-ban me-2"></i> Cannot Delete
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Duplicate Department Modal -->
<div class="modal fade" id="duplicateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-clone text-success me-2"></i>
                    Duplicate Department
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.departments.store') }}">
                @csrf
                <input type="hidden" name="duplicate_from" value="{{ $department->id }}">
                <div class="modal-body">
                    <p>Create a new department by duplicating <strong>"{{ $department->name }}"</strong>.</p>
                    <div class="mb-3">
                        <label class="form-label">New Department Name</label>
                        <input type="text" name="name" class="form-control" value="{{ $department->name }} - Copy" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Department Code</label>
                        <input type="text" name="code" class="form-control" value="{{ $department->code ? $department->code . '_COPY' : '' }}">
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="copy_employees" id="copyEmployees">
                        <label class="form-check-label" for="copyEmployees">
                            Copy employees to new department
                        </label>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">Duplicate Department</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character count for description
    const description = document.getElementById('descriptionInput');
    const charCount = document.getElementById('charCount');
    
    if (description) {
        description.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Generate department code
    const generateCodeBtn = document.getElementById('generateCode');
    const codeInput = document.getElementById('codeInput');
    
    if (generateCodeBtn && codeInput) {
        generateCodeBtn.addEventListener('click', function() {
            const name = document.querySelector('input[name="name"]').value.trim();
            if (name) {
                // Generate code from name (first letters of words)
                const code = name.split(' ')
                    .filter(word => word.length > 0)
                    .map(word => word.charAt(0).toUpperCase())
                    .join('')
                    .substring(0, 5);
                
                // Add timestamp to ensure uniqueness
                const timestamp = Date.now().toString().slice(-3);
                codeInput.value = code + timestamp;
            } else {
                alert('Please enter department name first');
            }
        });
    }

    // Icon selection
    const iconSelect = document.getElementById('iconSelect');
    const iconPreview = document.getElementById('iconPreview');
    const selectedIcon = document.getElementById('selectedIcon');
    const colorInput = document.getElementById('colorInput');
    
    if (iconSelect) {
        iconSelect.addEventListener('change', function() {
            const iconClass = this.value;
            iconPreview.className = `fas ${iconClass} fa-2x`;
            selectedIcon.value = iconClass;
            updateCurrentDeptIcon();
        });
    }
    
    // Color picker
    if (colorInput) {
        colorInput.addEventListener('input', function() {
            const color = this.value;
            iconPreview.style.color = color;
            updateCurrentDeptIcon();
        });
    }
    
    // Update current department icon in sidebar
    function updateCurrentDeptIcon() {
        const currentDeptIconImg = document.getElementById('currentDeptIconImg');
        const currentDeptIcon = document.getElementById('currentDeptIcon');
        const iconClass = iconSelect ? iconSelect.value : '{{ $department->icon ?? "fa-building" }}';
        const color = colorInput ? colorInput.value : '{{ $department->color ?? "#3498db" }}';
        
        if (currentDeptIconImg) {
            currentDeptIconImg.className = `fas ${iconClass}`;
            currentDeptIconImg.style.color = color;
        }
        
        if (currentDeptIcon) {
            currentDeptIcon.style.backgroundColor = color + '20';
        }
    }
    
    // Update department name in sidebar
    const nameInput = document.querySelector('input[name="name"]');
    const currentDeptName = document.getElementById('currentDeptName');
    
    if (nameInput && currentDeptName) {
        nameInput.addEventListener('input', function() {
            currentDeptName.textContent = this.value || '{{ $department->name }}';
        });
    }
    
    // Update status in sidebar
    const statusSelect = document.getElementById('statusSelect');
    const currentStatusBadge = document.getElementById('currentStatusBadge');
    
    if (statusSelect && currentStatusBadge) {
        statusSelect.addEventListener('change', function() {
            const status = this.value;
            const statusText = status.charAt(0).toUpperCase() + status.slice(1);
            
            // Update badge text
            currentStatusBadge.textContent = statusText;
            
            // Update badge color
            const statusColors = {
                'active': 'success',
                'inactive': 'secondary',
                'planned': 'info'
            };
            currentStatusBadge.className = `badge bg-${statusColors[status] || 'secondary'}`;
        });
    }
    
    // Form reset functionality
    const resetBtn = document.getElementById('resetForm');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to reset all changes? This will restore original values.')) {
                // Store original values from server
                const originalValues = {
                    name: "{{ $department->name }}",
                    code: "{{ $department->code ?? '' }}",
                    description: `{{ $department->description }}`,
                    parent_id: "{{ $department->parent_id }}",
                    head_id: "{{ $department->head_id }}",
                    status: "{{ $department->status ?? 'active' }}",
                    color: "{{ $department->color ?? '#3498db' }}",
                    icon: "{{ $department->icon ?? 'fa-building' }}",
                    order: "{{ $department->order ?? 0 }}"
                };
                
                // Reset form fields
                document.querySelector('input[name="name"]').value = originalValues.name;
                document.querySelector('input[name="code"]').value = originalValues.code;
                document.querySelector('textarea[name="description"]').value = originalValues.description;
                document.querySelector('select[name="parent_id"]').value = originalValues.parent_id;
                document.querySelector('select[name="head_id"]').value = originalValues.head_id;
                document.querySelector('select[name="status"]').value = originalValues.status;
                document.querySelector('input[name="color"]').value = originalValues.color;
                document.querySelector('input[name="order"]').value = originalValues.order;
                
                if (iconSelect) {
                    iconSelect.value = originalValues.icon;
                    iconPreview.className = `fas ${originalValues.icon} fa-2x`;
                    iconPreview.style.color = originalValues.color;
                    selectedIcon.value = originalValues.icon;
                }
                
                if (charCount) {
                    charCount.textContent = originalValues.description.length;
                }
                
                // Reset sidebar preview
                if (currentDeptName) currentDeptName.textContent = originalValues.name;
                if (currentStatusBadge) {
                    currentStatusBadge.textContent = originalValues.status.charAt(0).toUpperCase() + originalValues.status.slice(1);
                    const statusColors = {
                        'active': 'success',
                        'inactive': 'secondary',
                        'planned': 'info'
                    };
                    currentStatusBadge.className = `badge bg-${statusColors[originalValues.status] || 'secondary'}`;
                }
                
                updateCurrentDeptIcon();
                
                // Show success message
                showToast('Changes reset successfully', 'success');
            }
        });
    }
    
    // Form validation
    const form = document.getElementById('departmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.querySelector('input[name="name"]').value.trim();
            if (!name) {
                e.preventDefault();
                showToast('Please enter a department name', 'error');
                return false;
            }
            
            // Check for duplicate code (AJAX validation)
            const code = document.querySelector('input[name="code"]').value.trim();
            if (code) {
                // You can add AJAX validation here for real-time code check
                // For now, just basic validation
                if (!/^[A-Z0-9_]{2,10}$/.test(code)) {
                    e.preventDefault();
                    showToast('Department code must be 2-10 characters, uppercase letters, numbers and underscores only', 'error');
                    return false;
                }
            }
            
            // Check if department is being set as its own parent
            const parentId = document.querySelector('select[name="parent_id"]').value;
            if (parentId === "{{ $department->id }}") {
                e.preventDefault();
                showToast('A department cannot be its own parent', 'error');
                return false;
            }
            
            return true;
        });
    }
    
    // Toast notification function
    function showToast(message, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'error' ? 'danger' : type} alert-dismissible fade show position-fixed`;
        toast.style.top = '20px';
        toast.style.right = '20px';
        toast.style.zIndex = '9999';
        toast.style.minWidth = '300px';
        toast.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        document.body.appendChild(toast);
        
        // Auto remove after 3 seconds
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
    
    // Real-time form validation for code
    if (codeInput) {
        codeInput.addEventListener('blur', function() {
            const code = this.value.trim();
            if (code && !/^[A-Z0-9_]{2,10}$/.test(code)) {
                this.classList.add('is-invalid');
                const feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.textContent = 'Code must be 2-10 uppercase letters, numbers, or underscores';
                if (!this.nextElementSibling.classList.contains('invalid-feedback')) {
                    this.parentNode.insertBefore(feedback, this.nextElementSibling);
                }
            } else {
                this.classList.remove('is-invalid');
                const feedback = this.nextElementSibling;
                if (feedback && feedback.classList.contains('invalid-feedback')) {
                    feedback.remove();
                }
            }
        });
    }
});
</script>
@endsection

@section('styles')
<style>
.page-header {
    padding: 1.5rem 0;
    border-bottom: 1px solid #eaeaea;
    margin-bottom: 2rem;
}

.card {
    border: none;
    border-radius: 12px;
}

.section-title {
    color: #2c3e50;
    font-weight: 600;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #f0f0f0;
}

.input-group-text {
    background-color: #f8f9fa;
    border-color: #e9ecef;
}

.form-control:focus, .form-select:focus {
    border-color: #3498db;
    box-shadow: 0 0 0 0.2rem rgba(52, 152, 219, 0.25);
}

.icon-preview {
    height: 100%;
    min-height: 60px;
    background-color: #f8f9fa;
    border-radius: 8px;
}

.department-icon {
    width: 50px;
    height: 50px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.sticky-top {
    position: sticky;
    z-index: 1000;
}

.timeline {
    position: relative;
    padding-left: 20px;
}

.timeline-item {
    position: relative;
    margin-bottom: 1rem;
}

.timeline-marker {
    position: absolute;
    left: -20px;
    top: 5px;
    width: 10px;
    height: 10px;
    border-radius: 50%;
}

.timeline-content {
    padding-left: 10px;
}

.btn-success {
    background-color: #2ecc71;
    border-color: #2ecc71;
    padding: 0.5rem 1.5rem;
}

.btn-success:hover {
    background-color: #27ae60;
    border-color: #27ae60;
}

.step-progress {
    position: relative;
    margin: 2rem 0;
}

.step-indicators {
    position: relative;
    margin-top: -10px;
}

.step {
    text-align: center;
    position: relative;
    z-index: 1;
}

.step-icon {
    width: 40px;
    height: 40px;
    background-color: #e9ecef;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 0.5rem;
    color: #6c757d;
    font-size: 1.2rem;
}

.step.active .step-icon {
    background-color: #3498db;
    color: white;
}

.step-label {
    font-size: 0.875rem;
    color: #6c757d;
    display: block;
}

.step.active .step-label {
    color: #3498db;
    font-weight: 500;
}

.stat-card {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    transition: all 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .sticky-top {
        position: static;
    }
    
    .page-header .btn {
        margin-top: 1rem;
        width: 100%;
    }
    
    .department-icon {
        width: 40px;
        height: 40px;
        font-size: 1.2rem;
    }
}

/* Form validation styles */
.is-invalid {
    border-color: #dc3545;
}

.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.form-control-color {
    height: 38px;
    padding: 0.375rem;
    cursor: pointer;
}

/* Modal styles */
.modal-content {
    border: none;
    border-radius: 12px;
}

.alert {
    border-radius: 8px;
    border: none;
}
</style>
@endsection