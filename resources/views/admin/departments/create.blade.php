@extends('admin.layout.app')

@section('page-title', 'Add Department')
@section('page-subtitle', 'Create new department')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Section -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title">Add Department</h2>
                    <p class="page-subtitle text-muted mb-0">Create a new department for your organization</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i> Back to Departments
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row">
                    <!-- Form Section -->
                    <div class="col-lg-8">
                        <form method="POST" action="{{ route('admin.departments.store') }}" id="departmentForm">
                            @csrf
                            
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
                                               value="{{ old('name') }}"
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
                                               value="{{ old('code') }}"
                                               placeholder="e.g., HR, IT, FIN"
                                               maxlength="10">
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
                                                  placeholder="Describe the department's purpose, responsibilities, and scope">{{ old('description') }}</textarea>
                                        @error('description')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="d-flex justify-content-between mt-1">
                                        <small class="form-text text-muted">Provide a detailed description of the department</small>
                                        <small class="form-text text-muted"><span id="charCount">0</span>/500 characters</small>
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
                                            <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                                                <option value="">No Parent (Top Level)</option>
                                                @foreach($parentDepartments as $parent)
                                                    <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                                        {{ $parent->name }}
                                                    </option>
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
                                            <select name="head_id" class="form-select @error('head_id') is-invalid @enderror">
                                                <option value="">Select Department Head</option>
                                                @foreach($users as $user)
                                                    <option value="{{ $user->id }}" {{ old('head_id') == $user->id ? 'selected' : '' }}>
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
                                            <select name="status" class="form-select @error('status') is-invalid @enderror">
                                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="planned" {{ old('status') == 'planned' ? 'selected' : '' }}>Planned</option>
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
                                                   value="{{ old('color', '#3498db') }}"
                                                   title="Choose department color">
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
                                                    <option value="fa-building" {{ old('icon', 'fa-building') == 'fa-building' ? 'selected' : '' }}>Building</option>
                                                    <option value="fa-users" {{ old('icon') == 'fa-users' ? 'selected' : '' }}>Users</option>
                                                    <option value="fa-laptop-code" {{ old('icon') == 'fa-laptop-code' ? 'selected' : '' }}>Code</option>
                                                    <option value="fa-chart-line" {{ old('icon') == 'fa-chart-line' ? 'selected' : '' }}>Chart</option>
                                                    <option value="fa-handshake" {{ old('icon') == 'fa-handshake' ? 'selected' : '' }}>Handshake</option>
                                                    <option value="fa-bullhorn" {{ old('icon') == 'fa-bullhorn' ? 'selected' : '' }}>Bullhorn</option>
                                                    <option value="fa-calculator" {{ old('icon') == 'fa-calculator' ? 'selected' : '' }}>Calculator</option>
                                                    <option value="fa-heart" {{ old('icon') == 'fa-heart' ? 'selected' : '' }}>Heart</option>
                                                    <option value="fa-medkit" {{ old('icon') == 'fa-medkit' ? 'selected' : '' }}>Medical</option>
                                                    <option value="fa-graduation-cap" {{ old('icon') == 'fa-graduation-cap' ? 'selected' : '' }}>Education</option>
                                                    <option value="fa-truck" {{ old('icon') == 'fa-truck' ? 'selected' : '' }}>Logistics</option>
                                                    <option value="fa-shopping-cart" {{ old('icon') == 'fa-shopping-cart' ? 'selected' : '' }}>Sales</option>
                                                </select>
                                                @error('icon')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="icon-preview d-flex align-items-center justify-content-center border rounded p-3">
                                                <i class="fas {{ old('icon', 'fa-building') }} fa-2x text-primary" id="iconPreview"></i>
                                            </div>
                                        </div>
                                    </div>
                                    <input type="hidden" name="icon" id="selectedIcon" value="{{ old('icon', 'fa-building') }}">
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
                                               value="{{ old('order', 0) }}"
                                               min="0"
                                               max="999">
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
                                        <button type="reset" class="btn btn-light">
                                            <i class="fas fa-redo me-2"></i> Reset
                                        </button>
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check me-2"></i> Save Department
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Sidebar Information -->
                    <div class="col-lg-4">
                        <div class="sticky-top" style="top: 20px;">
                            <!-- Quick Tips -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-lightbulb text-warning me-2"></i>
                                        Quick Tips
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Use clear, descriptive department names</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Assign a department head for accountability</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Include all relevant responsibilities in description</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Set appropriate parent department for hierarchy</small>
                                        </li>
                                        <li class="mb-2">
                                            <i class="fas fa-check-circle text-success me-2"></i>
                                            <small>Choose unique department code for easy identification</small>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <!-- Department Preview -->
                            <div class="card border-0 shadow-sm mb-4">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-eye text-info me-2"></i>
                                        Department Preview
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="department-preview text-center">
                                        <div class="department-icon mb-3 mx-auto" id="previewIconContainer">
                                            <i class="fas {{ old('icon', 'fa-building') }} fa-3x" id="previewIcon" style="color: {{ old('color', '#3498db') }}"></i>
                                        </div>
                                        <h5 id="previewName">{{ old('name', 'Department Name') }}</h5>
                                        <p class="text-muted small" id="previewCode">
                                            @if(old('code'))
                                                Code: {{ old('code') }}
                                            @else
                                                Code: ---
                                            @endif
                                        </p>
                                        <p class="small" id="previewDescription">
                                            {{ old('description', 'Description will appear here...') }}
                                        </p>
                                        <div class="mt-3">
                                            @php
                                                $status = old('status', 'active');
                                                $statusColors = [
                                                    'active' => 'success',
                                                    'inactive' => 'secondary',
                                                    'planned' => 'info'
                                                ];
                                                $statusColor = $statusColors[$status] ?? 'secondary';
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}" id="previewStatus">
                                                {{ ucfirst($status) }}
                                            </span>
                                            @if(old('parent_id'))
                                                <span class="badge bg-secondary" id="previewParent">Has Parent</span>
                                            @else
                                                <span class="badge bg-secondary" id="previewParent">No Parent</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Recent Departments -->
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">
                                        <i class="fas fa-history text-secondary me-2"></i>
                                        Recent Departments
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="list-group list-group-flush">
                                        @forelse($recentDepartments as $recent)
                                            <div class="list-group-item px-0 py-2">
                                                <div class="d-flex align-items-center">
                                                    <div class="rounded-circle p-2 me-3" style="background-color: {{ $recent->color ? $recent->color . '20' : '#e3f2fd' }}; color: {{ $recent->color ?: '#1976d2' }}">
                                                        <i class="fas {{ $recent->icon ?? 'fa-building' }}"></i>
                                                    </div>
                                                    <div class="grow">
                                                        <h6 class="mb-0 small">{{ $recent->name }}</h6>
                                                        <small class="text-muted">{{ $recent->created_at->diffForHumans() }}</small>
                                                    </div>
                                                    <span class="badge bg-{{ $recent->status == 'active' ? 'success' : ($recent->status == 'inactive' ? 'secondary' : 'info') }}">
                                                        {{ ucfirst($recent->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center py-3">
                                                <i class="fas fa-building fa-2x text-muted mb-2"></i>
                                                <p class="small text-muted mb-0">No departments yet</p>
                                            </div>
                                        @endforelse
                                    </div>
                                    @if($recentDepartments->count() > 0)
                                        <div class="text-center mt-3">
                                            <a href="{{ route('admin.departments.index') }}" class="btn btn-sm btn-outline-primary">
                                                View All Departments
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Character count for description
    const description = document.querySelector('textarea[name="description"]');
    const charCount = document.getElementById('charCount');
    
    if (description) {
        // Initialize count with old value or 0
        charCount.textContent = description.value.length;
        
        description.addEventListener('input', function() {
            charCount.textContent = this.value.length;
        });
    }

    // Generate department code
    const generateCodeBtn = document.getElementById('generateCode');
    const codeInput = document.querySelector('input[name="code"]');
    
    if (generateCodeBtn) {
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
                
                // Update preview
                updateCodePreview();
            } else {
                alert('Please enter department name first');
            }
        });
    }

    // Icon selection
    const iconSelect = document.getElementById('iconSelect');
    const iconPreview = document.getElementById('iconPreview');
    const selectedIcon = document.getElementById('selectedIcon');
    const previewIcon = document.getElementById('previewIcon');
    
    if (iconSelect) {
        iconSelect.addEventListener('change', function() {
            const iconClass = this.value;
            iconPreview.className = `fas ${iconClass} fa-2x text-primary`;
            previewIcon.className = `fas ${iconClass} fa-3x`;
            selectedIcon.value = iconClass;
        });
    }

    // Color picker
    const colorPicker = document.querySelector('input[name="color"]');
    if (colorPicker) {
        colorPicker.addEventListener('input', function() {
            const color = this.value;
            previewIcon.style.color = color;
        });
    }

    // Real-time preview updates
    const nameInput = document.querySelector('input[name="name"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const parentSelect = document.querySelector('select[name="parent_id"]');
    const colorInput = document.querySelector('input[name="color"]');
    
    const previewName = document.getElementById('previewName');
    const previewCode = document.getElementById('previewCode');
    const previewDescription = document.getElementById('previewDescription');
    const previewStatus = document.getElementById('previewStatus');
    const previewParent = document.getElementById('previewParent');
    
    // Function to update code preview
    function updateCodePreview() {
        previewCode.textContent = codeInput.value ? `Code: ${codeInput.value}` : 'Code: ---';
    }
    
    // Update preview on input changes
    if (nameInput) {
        nameInput.addEventListener('input', function() {
            previewName.textContent = this.value || 'Department Name';
        });
    }
    
    if (codeInput) {
        codeInput.addEventListener('input', updateCodePreview);
    }
    
    if (description) {
        description.addEventListener('input', function() {
            previewDescription.textContent = this.value || 'Description will appear here...';
        });
    }
    
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            const status = this.value;
            const statusText = status.charAt(0).toUpperCase() + status.slice(1);
            previewStatus.textContent = statusText;
            
            // Update badge color based on status
            const statusClasses = {
                'active': 'bg-success',
                'inactive': 'bg-secondary',
                'planned': 'bg-info'
            };
            
            previewStatus.className = `badge ${statusClasses[status] || 'bg-secondary'}`;
        });
    }
    
    if (parentSelect) {
        parentSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const parentText = selectedOption.text;
            previewParent.textContent = selectedOption.value ? 'Has Parent' : 'No Parent';
        });
    }
    
    if (colorInput) {
        colorInput.addEventListener('input', function() {
            const color = this.value;
            previewIcon.style.color = color;
        });
    }

    // Form validation
    const form = document.getElementById('departmentForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const name = document.querySelector('input[name="name"]').value.trim();
            if (!name) {
                e.preventDefault();
                alert('Please enter a department name');
                return false;
            }
            
            // Check for duplicate code
            const code = document.querySelector('input[name="code"]').value.trim();
            if (code) {
                // You can add AJAX validation here for real-time code check
                // For now, just basic validation
                if (!/^[A-Z0-9]{2,10}$/.test(code)) {
                    e.preventDefault();
                    alert('Department code must be 2-10 characters, uppercase letters and numbers only');
                    return false;
                }
            }
            
            return true;
        });
    }

    // Initialize preview with old values
    updateCodePreview();
    
    // Set initial icon preview color
    if (colorInput && previewIcon) {
        previewIcon.style.color = colorInput.value;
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
    width: 80px;
    height: 80px;
    background-color: #f8f9fa;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    border: 2px solid #e9ecef;
}

.sticky-top {
    position: sticky;
    z-index: 1000;
}

.badge {
    font-size: 0.75em;
    font-weight: 500;
    padding: 0.35em 0.65em;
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

.btn-success {
    background-color: #2ecc71;
    border-color: #2ecc71;
    padding: 0.5rem 1.5rem;
}

.btn-success:hover {
    background-color: #27ae60;
    border-color: #27ae60;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #f0f0f0;
}

.list-group-item:last-child {
    border-bottom: none;
}

.form-text {
    font-size: 0.875rem;
}

.form-control-color {
    height: 38px;
    padding: 0.375rem;
    cursor: pointer;
}

.department-preview {
    padding: 1rem;
}

#previewDescription {
    min-height: 40px;
    font-size: 0.875rem;
}

.flex-grow-1 {
    flex-grow: 1;
}
</style>
@endsection