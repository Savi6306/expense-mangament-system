@extends('admin.layout.app')

@section('page-title', $department->name)
@section('page-subtitle', 'Department Details')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header Section -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title">{{ $department->name }}</h2>
                    <p class="page-subtitle text-muted mb-0">Complete department information and management</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.departments.edit', $department) }}" class="btn btn-outline-primary">
                            <i class="fas fa-edit me-2"></i> Edit
                        </a>
                        <a href="{{ route('admin.departments.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Back
                        </a>
                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                            <i class="fas fa-trash me-2"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row">
            <!-- Left Column: Department Info -->
            <div class="col-lg-8">
                <!-- Department Overview Card -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 text-center">
                                <div class="department-icon-main mb-3 mx-auto" 
                                     style="background-color: {{ $department->color ? $department->color . '20' : '#e3f2fd' }};">
                                    <i class="fas {{ $department->icon ?? 'fa-building' }} fa-3x" 
                                       style="color: {{ $department->color ?: '#3498db' }}"></i>
                                </div>
                                <div class="mb-3">
                                    <span class="badge bg-{{ $department->status == 'active' ? 'success' : ($department->status == 'inactive' ? 'secondary' : 'info') }} fs-6">
                                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                        {{ ucfirst($department->status) }}
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-9">
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <h5 class="text-muted mb-1">Department Code</h5>
                                        <h4 class="mb-0">
                                            <i class="fas fa-hashtag text-primary me-2"></i>
                                            {{ $department->code ?? 'N/A' }}
                                        </h4>
                                    </div>
                                    <div class="col-md-6">
                                        <h5 class="text-muted mb-1">Display Order</h5>
                                        <h4 class="mb-0">
                                            <i class="fas fa-sort-numeric-up text-primary me-2"></i>
                                            {{ $department->order ?? 0 }}
                                        </h4>
                                    </div>
                                </div>
                                
                                <h5 class="text-muted mb-2">Description</h5>
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <p class="mb-0">
                                            {{ $department->description ?? 'No description provided.' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Hierarchy and Relationships -->
                <div class="row">
                    <!-- Parent Department -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-sitemap text-primary me-2"></i>
                                    Parent Department
                                </h6>
                            </div>
                            <div class="card-body text-center">
                                @if($department->parent)
                                    <div class="department-icon-sm mb-3 mx-auto" 
                                         style="background-color: {{ $department->parent->color ? $department->parent->color . '20' : '#f5f5f5' }};">
                                        <i class="fas {{ $department->parent->icon ?? 'fa-building' }}" 
                                           style="color: {{ $department->parent->color ?: '#757575' }}"></i>
                                    </div>
                                    <h5>{{ $department->parent->name }}</h5>
                                    <p class="text-muted small mb-2">Code: {{ $department->parent->code ?? 'N/A' }}</p>
                                    <a href="{{ route('admin.departments.show', $department->parent) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        View Details
                                    </a>
                                @else
                                    <div class="py-4">
                                        <i class="fas fa-layer-group fa-2x text-muted mb-3"></i>
                                        <h5 class="text-muted">Top Level Department</h5>
                                        <p class="small text-muted">This department has no parent</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Department Head -->
                    <div class="col-md-6 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-light">
                                <h6 class="mb-0">
                                    <i class="fas fa-user-tie text-success me-2"></i>
                                    Department Head
                                </h6>
                            </div>
                            <div class="card-body text-center">
                                @if($department->head)
                                    <div class="avatar-lg mb-3 mx-auto">
                                        <img src="{{ $department->head->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($department->head->name) . '&background=random' }}" 
                                             class="rounded-circle" 
                                             alt="{{ $department->head->name }}"
                                             width="80" height="80">
                                    </div>
                                    <h5>{{ $department->head->name }}</h5>
                                    <p class="text-muted small mb-2">{{ $department->head->email }}</p>
                                    @if($department->head->designation)
                                        <p class="small mb-3">{{ $department->head->designation }}</p>
                                    @endif
                                    <a href="#" class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-envelope me-1"></i> Contact
                                    </a>
                                @else
                                    <div class="py-4">
                                        <i class="fas fa-user-slash fa-2x text-muted mb-3"></i>
                                        <h5 class="text-muted">No Head Assigned</h5>
                                        <p class="small text-muted">Assign a department head for better management</p>
                                        <a href="{{ route('admin.departments.edit', $department) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-user-plus me-1"></i> Assign Head
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Child Departments -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <h6 class="mb-0">
                            <i class="fas fa-code-branch text-warning me-2"></i>
                            Child Departments
                            <span class="badge bg-secondary ms-2">{{ $department->children->count() }}</span>
                        </h6>
                        @if($department->children->count() > 0)
                            <a href="{{ route('admin.departments.index', ['parent_id' => $department->id]) }}" 
                               class="btn btn-sm btn-outline-primary">
                                View All
                            </a>
                        @endif
                    </div>
                    <div class="card-body">
                        @if($department->children->count() > 0)
                            <div class="row">
                                @foreach($department->children->take(4) as $child)
                                    <div class="col-md-6 mb-3">
                                        <div class="card border h-100">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center">
                                                    <div class="department-icon-xs me-3" 
                                                         style="background-color: {{ $child->color ? $child->color . '20' : '#f5f5f5' }};">
                                                        <i class="fas {{ $child->icon ?? 'fa-building' }}" 
                                                           style="color: {{ $child->color ?: '#757575' }}"></i>
                                                    </div>
                                                    <div class="grow">
                                                        <h6 class="mb-0">{{ $child->name }}</h6>
                                                        <small class="text-muted">{{ $child->code ?? 'No code' }}</small>
                                                    </div>
                                                    <span class="badge bg-{{ $child->status == 'active' ? 'success' : ($child->status == 'inactive' ? 'secondary' : 'info') }}">
                                                        {{ ucfirst($child->status) }}
                                                    </span>
                                                </div>
                                                <div class="mt-2">
                                                    <a href="{{ route('admin.departments.show', $child) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        View
                                                    </a>
                                                    <a href="{{ route('admin.departments.edit', $child) }}" 
                                                       class="btn btn-sm btn-outline-secondary">
                                                        Edit
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            
                            @if($department->children->count() > 4)
                                <div class="text-center mt-3">
                                    <a href="{{ route('admin.departments.index', ['parent_id' => $department->id]) }}" 
                                       class="btn btn-outline-primary">
                                        View All {{ $department->children->count() }} Child Departments
                                    </a>
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-folder-open fa-2x text-muted mb-3"></i>
                                <h5 class="text-muted">No Child Departments</h5>
                                <p class="text-muted small">This department has no sub-departments</p>
                                <a href="{{ route('admin.departments.create', ['parent_id' => $department->id]) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-plus me-1"></i> Add Child Department
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Statistics and Actions -->
            <div class="col-lg-4">
                <div class="sticky-top" style="top: 20px;">
                    <!-- Statistics Card -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-chart-bar text-info me-2"></i>
                                Department Statistics
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-6 mb-3">
                                    <div class="stat-card border rounded p-3">
                                        <h3 class="mb-1 text-primary">{{ $department->employees_count }}</h3>
                                        <small class="text-muted">Employees</small>
                                    </div>
                                </div>
                                <div class="col-6 mb-3">
                                    <div class="stat-card border rounded p-3">
                                        <h3 class="mb-1 text-success">{{ $department->children->count() }}</h3>
                                        <small class="text-muted">Child Depts</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Created</span>
                                    <strong>{{ $department->created_at->format('M d, Y') }}</strong>
                                </div>
                                <div class="d-flex justify-content-between mb-2">
                                    <span class="text-muted">Last Updated</span>
                                    <strong>{{ $department->updated_at->diffForHumans() }}</strong>
                                </div>
                                @if($department->createdBy)
                                    <div class="d-flex justify-content-between">
                                        <span class="text-muted">Created By</span>
                                        <strong>{{ $department->createdBy->name }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-bolt text-warning me-2"></i>
                                Quick Actions
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('admin.departments.create', ['parent_id' => $department->id]) }}" 
                                   class="btn btn-outline-primary btn-sm text-start">
                                    <i class="fas fa-plus me-2"></i> Add Child Department
                                </a>
                                <a href="#" class="btn btn-outline-success btn-sm text-start" data-bs-toggle="modal" data-bs-target="#addEmployeeModal">
                                    <i class="fas fa-user-plus me-2"></i> Add Employee
                                </a>
                                <a href="#" class="btn btn-outline-info btn-sm text-start">
                                    <i class="fas fa-chart-pie me-2"></i> View Reports
                                </a>
                                <a href="#" class="btn btn-outline-secondary btn-sm text-start">
                                    <i class="fas fa-clone me-2"></i> Duplicate Department
                                </a>
                                <a href="{{ route('admin.departments.export') }}?department_id={{ $department->id }}" 
                                   class="btn btn-outline-dark btn-sm text-start">
                                    <i class="fas fa-file-export me-2"></i> Export Data
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-light">
                            <h6 class="mb-0">
                                <i class="fas fa-history text-secondary me-2"></i>
                                Recent Activity
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="timeline">
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-success"></div>
                                    <div class="timeline-content">
                                        <small class="text-muted">{{ $department->updated_at->diffForHumans() }}</small>
                                        <p class="mb-0 small">Department information updated</p>
                                    </div>
                                </div>
                                @if($department->head)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-primary"></div>
                                        <div class="timeline-content">
                                            <small class="text-muted">{{ $department->updated_at->subDays(2)->diffForHumans() }}</small>
                                            <p class="mb-0 small">Department head assigned</p>
                                        </div>
                                    </div>
                                @endif
                                <div class="timeline-item">
                                    <div class="timeline-marker bg-info"></div>
                                    <div class="timeline-content">
                                        <small class="text-muted">{{ $department->created_at->diffForHumans() }}</small>
                                        <p class="mb-0 small">Department created</p>
                                    </div>
                                </div>
                                @if($department->employees_count > 0)
                                    <div class="timeline-item">
                                        <div class="timeline-marker bg-warning"></div>
                                        <div class="timeline-content">
                                            <small class="text-muted">{{ $department->created_at->addDays(1)->diffForHumans() }}</small>
                                            <p class="mb-0 small">{{ $department->employees_count }} employees assigned</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employees Section -->
        @if($department->employees_count > 0)
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">
                        <i class="fas fa-users text-success me-2"></i>
                        Department Employees
                        <span class="badge bg-secondary ms-2">{{ $department->employees_count }}</span>
                    </h6>
                    <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#manageEmployeesModal">
                        <i class="fas fa-cog me-1"></i> Manage
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Employee</th>
                                    <th>Email</th>
                                    <th>Designation</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($department->employees->take(10) as $employee)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar me-3">
                                                    <img src="{{ $employee->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($employee->name) . '&background=random' }}" 
                                                         class="rounded-circle" 
                                                         alt="{{ $employee->name }}"
                                                         width="40" height="40">
                                                </div>
                                                <div>
                                                    <h6 class="mb-0">{{ $employee->name }}</h6>
                                                    <small class="text-muted">EMP{{ str_pad($employee->id, 4, '0', STR_PAD_LEFT) }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ $employee->email }}</td>
                                        <td>{{ $employee->designation ?? 'N/A' }}</td>
                                        <td>
                                            <span class="badge bg-{{ $employee->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($employee->status ?? 'active') }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="#" class="btn btn-outline-info">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="#" class="btn btn-outline-primary">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    
                    @if($department->employees_count > 10)
                        <div class="text-center mt-3">
                            <a href="#" class="btn btn-outline-primary">
                                View All {{ $department->employees_count }} Employees
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif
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
                
                @if($department->children->count() > 0)
                    <div class="alert alert-danger small">
                        <i class="fas fa-code-branch me-2"></i>
                        This department has {{ $department->children->count() }} child departments. They need to be reassigned before deletion.
                    </div>
                @endif
                
                <p class="text-muted small mb-0">
                    @if($department->employees_count == 0 && $department->children->count() == 0)
                        All associated data will be permanently removed.
                    @else
                        Department cannot be deleted until employees and child departments are reassigned.
                    @endif
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                @if($department->employees_count == 0 && $department->children->count() == 0)
                    <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" class="d-inline">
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

<!-- Add Employee Modal -->
<div class="modal fade" id="addEmployeeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-user-plus text-success me-2"></i>
                    Add Employee to Department
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="addEmployeeForm">
                    <div class="mb-3">
                        <label class="form-label">Select Employee</label>
                        <select class="form-select" required>
                            <option value="">Choose employee...</option>
                            <!-- Populate with users not in this department -->
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Designation in Department</label>
                        <input type="text" class="form-control" placeholder="e.g., Senior Developer">
                    </div>
                </form>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="addEmployeeForm" class="btn btn-success">Add Employee</button>
            </div>
        </div>
    </div>
</div>

<!-- Manage Employees Modal -->
<div class="modal fade" id="manageEmployeesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title">
                    <i class="fas fa-users-cog text-primary me-2"></i>
                    Manage Department Employees
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">Manage employees in {{ $department->name }} department</p>
                <!-- Employee management interface would go here -->
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary">Save Changes</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Export functionality
    const exportBtn = document.querySelector('[data-export]');
    if (exportBtn) {
        exportBtn.addEventListener('click', function(e) {
            e.preventDefault();
            const format = this.getAttribute('data-format') || 'csv';
            const url = `{{ route('admin.departments.export') }}?department_id={{ $department->id }}&format=${format}`;
            window.location.href = url;
        });
    }
    
    // Delete modal validation
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function() {
            const hasEmployees = {{ $department->employees_count }} > 0;
            const hasChildren = {{ $department->children->count() }} > 0;
            
            if (hasEmployees || hasChildren) {
                // Disable delete button
                const deleteBtn = deleteModal.querySelector('button[type="submit"]');
                if (deleteBtn) deleteBtn.disabled = true;
            }
        });
    }
    
    // Copy department code
    const copyCodeBtn = document.getElementById('copyCodeBtn');
    if (copyCodeBtn) {
        copyCodeBtn.addEventListener('click', function() {
            const code = '{{ $department->code }}';
            navigator.clipboard.writeText(code).then(() => {
                // Show success message
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
                setTimeout(() => {
                    this.innerHTML = originalText;
                }, 2000);
            });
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

.department-icon-main {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 3px solid #fff;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.department-icon-sm {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.department-icon-xs {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
}

.avatar {
    position: relative;
}

.avatar-lg {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    overflow: hidden;
    margin: 0 auto;
    border: 3px solid #f8f9fa;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.stat-card {
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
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

.btn-group .btn {
    border-radius: 8px;
}

.badge {
    font-size: 0.75em;
    font-weight: 500;
    padding: 0.35em 0.65em;
}

.flex-grow-1 {
    flex-grow: 1;
}

.sticky-top {
    position: sticky;
    z-index: 1000;
}

.table th {
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
    border-bottom: 2px solid #dee2e6;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.modal-content {
    border: none;
    border-radius: 12px;
}

.alert {
    border-radius: 8px;
    border: none;
}

@media (max-width: 768px) {
    .sticky-top {
        position: static;
    }
    
    .department-icon-main {
        width: 80px;
        height: 80px;
    }
    
    .btn-group {
        flex-wrap: wrap;
        gap: 0.5rem;
    }
    
    .btn-group .btn {
        flex: 1;
        min-width: 120px;
    }
}
</style>
@endsection