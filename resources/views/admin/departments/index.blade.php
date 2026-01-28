@extends('admin.layout.app')

@section('page-title', 'Departments')
@section('page-subtitle', 'Manage company departments')

@section('content')
<div class="row">
    <div class="col-12">
        <!-- Header with Stats -->
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2 class="page-title">Departments</h2>
                    <p class="page-subtitle text-muted mb-0">Manage your company's organizational structure</p>
                </div>
                <div class="col-md-6 d-flex justify-content-end">
                    <div class="btn-group me-3">
                        <button type="button" class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ route('admin.departments.index', ['status' => 'all']) }}">All Departments</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.departments.index', ['status' => 'active']) }}">Active</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.departments.index', ['status' => 'inactive']) }}">Inactive</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.departments.index', ['status' => 'planned']) }}">Planned</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i> Add Department
                    </a>
                </div>
            </div>
            
            <!-- Stats Cards -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-primary">
                                    <i class="fas fa-building"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Total Departments</h6>
                                    <h3 class="mb-0">{{ $stats['total_departments'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-success">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Total Employees</h6>
                                    <h3 class="mb-0">{{ $stats['total_employees'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-warning">
                                    <i class="fas fa-chart-line"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Active Departments</h6>
                                    <h3 class="mb-0">{{ $stats['active_departments'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="stat-icon bg-info">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div class="ms-3">
                                    <h6 class="mb-0">Updated</h6>
                                    <h3 class="mb-0">{{ $stats['last_updated'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Card -->
        <div class="card border-0 shadow-sm mt-4">
            <div class="card-body p-0">
                <!-- Table Header with Search and Bulk Actions -->
                <div class="table-header border-bottom p-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="search-box">
                                <i class="fas fa-search"></i>
                                <input type="text" id="searchInput" class="form-control" placeholder="Search departments..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="col-md-6 d-flex justify-content-end align-items-center">
                            <button type="button" class="btn btn-outline-secondary me-2" id="bulkActionsBtn" style="display: none;">
                                <i class="fas fa-tasks me-1"></i> Bulk Actions
                            </button>
                            <div class="btn-group me-2" role="group">
                                <button type="button" class="btn btn-outline-secondary active" id="listViewBtn">
                                    <i class="fas fa-th-list"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="gridViewBtn">
                                    <i class="fas fa-th-large"></i>
                                </button>
                            </div>
                            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#exportModal">
                                <i class="fas fa-download me-1"></i> Export
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Departments Table -->
                <div class="table-responsive" id="listView">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="selectAll">
                                    </div>
                                </th>
                                <th>
                                    <a href="{{ route('admin.departments.index', array_merge(request()->except('page'), ['sort' => 'name', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="sortable-link">
                                        Department Name
                                        @if(request('sort') == 'name')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Description</th>
                                <th>
                                    <a href="{{ route('admin.departments.index', array_merge(request()->except('page'), ['sort' => 'employee_count', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="sortable-link">
                                        Employees
                                        @if(request('sort') == 'employee_count')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>
                                    <a href="{{ route('admin.departments.index', array_merge(request()->except('page'), ['sort' => 'status', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="sortable-link">
                                        Status
                                        @if(request('sort') == 'status')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Parent Department</th>
                                <th>
                                    <a href="{{ route('admin.departments.index', array_merge(request()->except('page'), ['sort' => 'created_at', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc'])) }}" class="sortable-link">
                                        Created
                                        @if(request('sort') == 'created_at')
                                            <i class="fas fa-sort-{{ request('direction') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="150" class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($departments as $department)
                            <tr>
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input row-checkbox" type="checkbox" value="{{ $department->id }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="department-icon rounded-circle me-3" style="background-color: {{ $department->color ? $department->color . '20' : '#e3f2fd' }}; color: {{ $department->color ?: '#1976d2' }};">
                                            <i class="fas {{ $department->icon ?? 'fa-building' }}"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0">{{ $department->name }}</h6>
                                            <small class="text-muted">Code: {{ $department->code ?? 'N/A' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="mb-0 text-truncate" style="max-width: 200px;" title="{{ $department->description }}">
                                        {{ $department->description ? Str::limit($department->description, 80) : 'No description provided' }}
                                    </p>
                                </td>
                                <td>
                                    @if($department->employees_count > 0)
                                    <div class="avatar-group">
                                        @php
                                            $employeeAvatars = $department->employees->take(3);
                                        @endphp
                                        @foreach($employeeAvatars as $employee)
                                            <div class="avatar avatar-xs" title="{{ $employee->name }}">
                                                <img src="{{ $employee->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($employee->name) . '&background=random' }}" 
                                                     class="rounded-circle" 
                                                     alt="{{ $employee->name }}">
                                            </div>
                                        @endforeach
                                        @if($department->employees_count > 3)
                                            <div class="avatar avatar-xs">
                                                <span class="avatar-title bg-secondary" title="+{{ $department->employees_count - 3 }} more">+{{ $department->employees_count - 3 }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    @endif
                                    <small class="text-muted d-block mt-1">{{ $department->employees_count }} employee(s)</small>
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'active' => 'success',
                                            'inactive' => 'secondary',
                                            'planned' => 'info'
                                        ];
                                        $statusColor = $statusColors[$department->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} rounded-pill">
                                        <i class="fas fa-circle me-1" style="font-size: 8px;"></i>
                                        {{ ucfirst($department->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($department->parent)
                                        <div class="d-flex align-items-center">
                                            <div class="department-icon-sm rounded-circle me-2" 
                                                 style="background-color: {{ $department->parent->color ? $department->parent->color . '20' : '#f5f5f5' }};">
                                                <i class="fas {{ $department->parent->icon ?? 'fa-building' }}" 
                                                   style="font-size: 12px; color: {{ $department->parent->color ?: '#757575' }};"></i>
                                            </div>
                                            <span>{{ $department->parent->name }}</span>
                                        </div>
                                    @else
                                        <span class="text-muted">No parent</span>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">{{ $department->created_at->format('M d, Y') }}</small>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-center gap-2">
                                        <a href="{{ route('admin.departments.edit', $department) }}" 
                                           class="btn btn-sm btn-outline-primary rounded-circle"
                                           data-bs-toggle="tooltip" 
                                           title="Edit Department">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <a href="{{ route('admin.departments.show', $department) }}" 
                                           class="btn btn-sm btn-outline-info rounded-circle"
                                           data-bs-toggle="tooltip" 
                                           title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <button class="btn btn-sm btn-outline-danger rounded-circle delete-btn"
                                                data-id="{{ $department->id }}"
                                                data-name="{{ $department->name }}"
                                                data-bs-toggle="tooltip" 
                                                title="Delete Department">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="empty-state">
                                        <i class="fas fa-building fa-3x text-muted mb-3"></i>
                                        <h5>No Departments Found</h5>
                                        <p class="text-muted">Get started by creating your first department</p>
                                        <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> Add Department
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Grid View (Hidden by default) -->
                <div class="row p-3 d-none" id="gridView">
                    @forelse($departments as $department)
                    <div class="col-md-6 col-lg-4 mb-3">
                        <div class="card department-card h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="department-icon-lg rounded-circle me-3" 
                                         style="background-color: {{ $department->color ? $department->color . '20' : '#e3f2fd' }}; color: {{ $department->color ?: '#1976d2' }};">
                                        <i class="fas {{ $department->icon ?? 'fa-building' }} fa-2x"></i>
                                    </div>
                                    <div class="grow">
                                        <h5 class="mb-0">{{ $department->name }}</h5>
                                        <small class="text-muted">{{ $department->code ?? 'No code' }}</small>
                                    </div>
                                    <span class="badge bg-{{ $department->status == 'active' ? 'success' : ($department->status == 'inactive' ? 'secondary' : 'info') }}">
                                        {{ ucfirst($department->status) }}
                                    </span>
                                </div>
                                
                                <p class="text-muted mb-3" style="min-height: 60px;">
                                    {{ $department->description ? Str::limit($department->description, 120) : 'No description provided' }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <small class="text-muted d-block">Employees</small>
                                        <strong>{{ $department->employees_count }}</strong>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block">Created</small>
                                        <strong>{{ $department->created_at->format('M d, Y') }}</strong>
                                    </div>
                                    @if($department->parent)
                                    <div>
                                        <small class="text-muted d-block">Parent</small>
                                        <strong>{{ $department->parent->name }}</strong>
                                    </div>
                                    @endif
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.departments.show', $department) }}" class="btn btn-sm btn-outline-info">
                                        <i class="fas fa-eye me-1"></i> View
                                    </a>
                                    <div class="btn-group">
                                        <a href="{{ route('admin.departments.edit', $department) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger delete-btn"
                                                data-id="{{ $department->id }}"
                                                data-name="{{ $department->name }}">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-12">
                        <div class="empty-state text-center py-5">
                            <i class="fas fa-building fa-3x text-muted mb-3"></i>
                            <h5>No Departments Found</h5>
                            <p class="text-muted">Get started by creating your first department</p>
                            <a href="{{ route('admin.departments.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add Department
                            </a>
                        </div>
                    </div>
                    @endforelse
                </div>

                <!-- Table Footer -->
                <div class="table-footer border-top p-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <form method="GET" action="{{ route('admin.departments.index') }}" class="d-flex align-items-center">
                                    <select name="per_page" class="form-select form-select-sm w-auto me-2" onchange="this.form.submit()">
                                        <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 per page</option>
                                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
                                    </select>
                                    <span class="text-muted">
                                        Showing {{ $departments->firstItem() ?? 0 }} to {{ $departments->lastItem() ?? 0 }} of {{ $departments->total() }} entries
                                    </span>
                                    @foreach(request()->except(['per_page', 'page']) as $key => $value)
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endforeach
                                </form>
                            </div>
                        </div>
                        <div class="col-md-6">
                            @if($departments->hasPages())
                            <nav class="d-flex justify-content-end">
                                <ul class="pagination pagination-sm mb-0">
                                    {{-- Previous Page Link --}}
                                    @if($departments->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $departments->previousPageUrl() }}" rel="prev">Previous</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach($departments->links()->elements[0] as $page => $url)
                                        @if($page == $departments->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link">{{ $page }}</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach

                                    {{-- Next Page Link --}}
                                    @if($departments->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $departments->nextPageUrl() }}" rel="next">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="bulkActionForm" method="POST" action="{{ route('admin.departments.bulk.actions') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Bulk Actions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>You have selected <span id="selectedCount">0</span> departments.</p>
                    <div class="mb-3">
                        <label class="form-label">Choose Action</label>
                        <select class="form-select" name="action" id="bulkActionSelect" required>
                            <option value="">Select an action...</option>
                            <option value="activate">Activate Selected</option>
                            <option value="deactivate">Deactivate Selected</option>
                            <option value="delete">Delete Selected</option>
                        </select>
                    </div>
                    <div class="alert alert-warning" id="deleteWarning" style="display: none;">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        This will permanently delete the selected departments. This action cannot be undone.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="applyBulkAction">Apply Action</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Export Modal -->
<div class="modal fade" id="exportModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="GET" action="{{ route('admin.departments.export') }}">
                <div class="modal-header">
                    <h5 class="modal-title">Export Departments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Format</label>
                        <select class="form-select" name="format" required>
                            <option value="csv">CSV</option>
                            <option value="excel">Excel</option>
                            <option value="pdf">PDF</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Columns to Include</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="name" checked>
                            <label class="form-check-label">Name</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="code" checked>
                            <label class="form-check-label">Code</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="description">
                            <label class="form-check-label">Description</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="status" checked>
                            <label class="form-check-label">Status</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="columns[]" value="employee_count" checked>
                            <label class="form-check-label">Employee Count</label>
                        </div>
                    </div>
                    @foreach(request()->except('page') as $key => $value)
                        @if(is_array($value))
                            @foreach($value as $val)
                                <input type="hidden" name="{{ $key }}[]" value="{{ $val }}">
                            @endforeach
                        @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Export</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Hidden Delete Forms -->
@foreach($departments as $department)
    <form method="POST" action="{{ route('admin.departments.destroy', $department) }}" id="delete-form-{{ $department->id }}" class="d-none">
        @csrf 
        @method('DELETE')
    </form>
@endforeach
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Delete confirmation
    document.querySelectorAll('.delete-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const departmentId = this.getAttribute('data-id');
            const departmentName = this.getAttribute('data-name');
            
            if(confirm(`Are you sure you want to delete "${departmentName}"? This action cannot be undone.`)) {
                document.getElementById(`delete-form-${departmentId}`).submit();
            }
        });
    });

    // Bulk selection
    const selectAll = document.getElementById('selectAll');
    const rowCheckboxes = document.querySelectorAll('.row-checkbox');
    const bulkActionsBtn = document.getElementById('bulkActionsBtn');
    
    selectAll.addEventListener('change', function() {
        rowCheckboxes.forEach(checkbox => {
            checkbox.checked = this.checked;
        });
        updateSelectedCount();
    });

    rowCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            if(!this.checked) {
                selectAll.checked = false;
            } else {
                const allChecked = [...rowCheckboxes].every(cb => cb.checked);
                selectAll.checked = allChecked;
            }
            updateSelectedCount();
        });
    });

    function updateSelectedCount() {
        const selectedCount = document.querySelectorAll('.row-checkbox:checked').length;
        const selectedCountElement = document.getElementById('selectedCount');
        if (selectedCountElement) {
            selectedCountElement.textContent = selectedCount;
        }
        
        if (bulkActionsBtn) {
            if (selectedCount > 0) {
                bulkActionsBtn.style.display = 'block';
            } else {
                bulkActionsBtn.style.display = 'none';
            }
        }
    }

    // Bulk actions modal
    bulkActionsBtn?.addEventListener('click', function() {
        const selectedCount = document.querySelectorAll('.row-checkbox:checked').length;
        if(selectedCount > 0) {
            const modal = new bootstrap.Modal(document.getElementById('bulkActionsModal'));
            modal.show();
        }
    });

    // Bulk action form handling
    const bulkActionForm = document.getElementById('bulkActionForm');
    const bulkActionSelect = document.getElementById('bulkActionSelect');
    const deleteWarning = document.getElementById('deleteWarning');
    
    if (bulkActionSelect) {
        bulkActionSelect.addEventListener('change', function() {
            if (this.value === 'delete') {
                deleteWarning.style.display = 'block';
            } else {
                deleteWarning.style.display = 'none';
            }
        });
    }
    
    if (bulkActionForm) {
        bulkActionForm.addEventListener('submit', function(e) {
            const selectedIds = Array.from(document.querySelectorAll('.row-checkbox:checked'))
                .map(checkbox => checkbox.value);
            
            if (selectedIds.length === 0) {
                e.preventDefault();
                alert('Please select at least one department.');
                return;
            }
            
            // Add selected IDs to form
            selectedIds.forEach(id => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = 'ids[]';
                input.value = id;
                this.appendChild(input);
            });
        });
    }

    // Search functionality with debounce
    const searchInput = document.getElementById('searchInput');
    let searchTimeout;
    
    searchInput?.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            const searchTerm = e.target.value.trim();
            const url = new URL(window.location.href);
            
            if (searchTerm) {
                url.searchParams.set('search', searchTerm);
            } else {
                url.searchParams.delete('search');
            }
            url.searchParams.delete('page'); // Reset to first page
            
            window.location.href = url.toString();
        }, 500);
    });

    // View toggle functionality
    const listViewBtn = document.getElementById('listViewBtn');
    const gridViewBtn = document.getElementById('gridViewBtn');
    const listView = document.getElementById('listView');
    const gridView = document.getElementById('gridView');
    
    listViewBtn?.addEventListener('click', function() {
        this.classList.add('active');
        gridViewBtn.classList.remove('active');
        listView.classList.remove('d-none');
        gridView.classList.add('d-none');
        localStorage.setItem('departmentView', 'list');
    });
    
    gridViewBtn?.addEventListener('click', function() {
        this.classList.add('active');
        listViewBtn.classList.remove('active');
        gridView.classList.remove('d-none');
        listView.classList.add('d-none');
        localStorage.setItem('departmentView', 'grid');
    });
    
    // Load saved view preference
    const savedView = localStorage.getItem('departmentView');
    if (savedView === 'grid') {
        gridViewBtn?.click();
    }

    // Status filter badges
    const statusBadges = document.querySelectorAll('.status-filter');
    statusBadges.forEach(badge => {
        badge.addEventListener('click', function(e) {
            e.preventDefault();
            const status = this.getAttribute('data-status');
            const url = new URL(window.location.href);
            
            if (status === 'all') {
                url.searchParams.delete('status');
            } else {
                url.searchParams.set('status', status);
            }
            url.searchParams.delete('page'); // Reset to first page
            
            window.location.href = url.toString();
        });
    });

    // Auto-submit filter on change
    const filterSelect = document.querySelector('select[name="status"]');
    filterSelect?.addEventListener('change', function() {
        this.form.submit();
    });
});
</script>
@endsection

@section('styles')
<style>
.page-header {
    padding: 1.5rem 0;
}

.stat-card {
    border: none;
    border-radius: 12px;
    transition: transform 0.2s;
}

.stat-card:hover {
    transform: translateY(-5px);
}

.stat-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
}

.department-icon {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}

.department-icon-sm {
    width: 24px;
    height: 24px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.department-icon-lg {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.search-box {
    position: relative;
}

.search-box .form-control {
    padding-left: 2.5rem;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.search-box i {
    position: absolute;
    left: 1rem;
    top: 50%;
    transform: translateY(-50%);
    color: #6c757d;
}

.avatar-group {
    display: flex;
    align-items: center;
}

.avatar {
    width: 32px;
    height: 32px;
    border: 2px solid white;
    margin-right: -10px;
}

.avatar:last-child {
    margin-right: 0;
}

.table-header {
    background-color: #f8f9fa;
}

.sortable-link {
    color: #495057;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
}

.sortable-link:hover {
    color: #0d6efd;
}

.btn-outline-primary.rounded-circle,
.btn-outline-info.rounded-circle,
.btn-outline-danger.rounded-circle {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 0;
}

.empty-state {
    padding: 3rem 1rem;
    text-align: center;
}

.empty-state i {
    opacity: 0.5;
}

.badge.rounded-pill {
    padding: 0.35em 0.65em;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.department-card {
    border: 1px solid #e0e0e0;
    border-radius: 8px;
    transition: box-shadow 0.3s;
}

.department-card:hover {
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.pagination .page-item.active .page-link {
    background-color: #0d6efd;
    border-color: #0d6efd;
}

.btn-group .btn.active {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}
</style>
@endsection