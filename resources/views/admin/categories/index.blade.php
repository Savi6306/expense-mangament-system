@extends('admin.layout.app')

@section('title', 'Expense Categories')
@section('page-title', 'Expense Categories')
@section('page-subtitle', 'Manage all expense categories')

@section('content')

<div class="row mb-4">
    <div class="col-md-8">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1">Expense Categories</h4>
                    <p class="text-muted mb-0">Total {{ $categories->total() }} categories</p>
                </div>
                <div class="d-flex gap-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-filter me-2"></i>Filter
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}">All Categories</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}">Active Only</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['status' => 'inactive']) }}">Inactive Only</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['type' => 'all']) }}">All Types</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['type' => 'income']) }}">Income</a></li>
                            <li><a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['type' => 'expense']) }}">Expense</a></li>
                        </ul>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        <i class="fas fa-plus me-2"></i>Add New
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="stat-card">
            <div class="row g-2">
                <div class="col-4 text-center">
                    <div class="text-primary fw-bold fs-4">{{ $totalCategories }}</div>
                    <div class="text-muted small">Total</div>
                </div>
                <div class="col-4 text-center">
                    <div class="text-success fw-bold fs-4">{{ $activeCategories }}</div>
                    <div class="text-muted small">Active</div>
                </div>
                <div class="col-4 text-center">
                    <div class="text-warning fw-bold fs-4">{{ $inactiveCategories }}</div>
                    <div class="text-muted small">Inactive</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <!-- Categories Table -->
        <div class="stat-card">
            @if($categories->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">#</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th>Order</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr>
                            <td>
                                <div class="category-color" style="background-color: {{ $category->color }}; width: 30px; height: 30px; border-radius: 6px;"></div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="category-icon me-3" style="background-color: {{ $category->color }}20; color: {{ $category->color }};">
                                        <i class="fas {{ $category->icon }}"></i>
                                    </div>
                                    <div>
                                        <div class="fw-medium">{{ $category->name }}</div>
                                        @if($category->description)
                                        <small class="text-muted">{{ Str::limit($category->description, 40) }}</small>
                                        @endif
                                        @if($category->parent)
                                        <div class="badge bg-light text-dark mt-1">
                                            <i class="fas fa-level-up-alt me-1"></i>Sub of: {{ $category->parent->name }}
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $category->type == 'income' ? 'bg-success' : 'bg-primary' }}">
                                    {{ ucfirst($category->type) }}
                                </span>
                            </td>
                            <td>
                                <div class="form-check form-switch">
                                    <input class="form-check-input status-toggle" type="checkbox" 
                                           data-id="{{ $category->id }}"
                                           {{ $category->is_active ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $category->order }}</span>
                            </td>
                            <td>
                                <div class="small">{{ $category->created_at->format('d M Y') }}</div>
                                <div class="text-muted smaller">{{ $category->created_at->format('h:i A') }}</div>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <!-- OPTION 1: Direct Edit Page Link -->
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    
                                    <button class="btn btn-sm btn-outline-info" 
                                            onclick="window.location.href='{{ route('admin.categories.show', $category->id) }}'">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger delete-category" 
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($categories->hasPages())
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Showing {{ $categories->firstItem() }} to {{ $categories->lastItem() }} of {{ $categories->total() }} entries
                </div>
                <div>
                    {{ $categories->links() }}
                </div>
            </div>
            @endif
            
            @else
            <div class="text-center py-5">
                <div class="mb-3">
                    <i class="fas fa-tags fa-3x text-muted"></i>
                </div>
                <h5 class="text-muted">No categories found</h5>
                <p class="text-muted">Start by adding your first expense category</p>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                    <i class="fas fa-plus me-2"></i>Add First Category
                </button>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Add Category Modal -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2"></i>Add New Category
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="addCategoryForm" action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Category Name</label>
                            <input type="text" class="form-control" name="name" required placeholder="Enter category name">
                            <div class="invalid-feedback" id="nameError"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Type</label>
                            <select class="form-select" name="type" required>
                                <option value="">Select Type</option>
                                <option value="income">Income</option>
                                <option value="expense" selected>Expense</option>
                            </select>
                            <div class="invalid-feedback" id="typeError"></div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label required">Color</label>
                            <div class="input-group">
                                <input type="color" class="form-control form-control-color" id="color_picker" value="#3498db" title="Choose color">
                                <input type="text" class="form-control" id="color_text" value="#3498db" placeholder="Hex color code">
                            </div>
                            <input type="hidden" name="color" id="color_hidden" value="#3498db">
                            <div class="invalid-feedback" id="colorError"></div>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Icon</label>
                            <div class="input-group">
                                <span class="input-group-text"><i id="iconPreview" class="fas fa-tag"></i></span>
                                <input type="text" class="form-control" name="icon" id="iconInput" value="fa-tag" placeholder="fa-tag">
                                <button type="button" class="btn btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#iconPickerModal">
                                    <i class="fas fa-th-large"></i>
                                </button>
                            </div>
                            <small class="text-muted">Font Awesome icon class</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Parent Category</label>
                            <select class="form-select" name="parent_id">
                                <option value="">None (Main Category)</option>
                                @foreach($parentCategories as $parent)
                                <option value="{{ $parent->id }}">{{ $parent->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Order</label>
                            <input type="number" class="form-control" name="order" value="0" min="0">
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="is_active">
                                <option value="1" selected>Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Enter category description"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary" id="addCategoryBtn">
                        <i class="fas fa-save me-2"></i>Save Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Icon Picker Modal -->
<div class="modal fade" id="iconPickerModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Select Icon</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="iconGrid">
                    <!-- Icons will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="successToast" class="toast align-items-center text-white bg-success border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
    <div id="errorToast" class="toast align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<style>
    /* Category Specific Styles */
    .category-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
    
    .category-color {
        border: 1px solid #dee2e6;
    }
    
    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 25px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid #e5e7eb;
    }
    
    .form-label.required:after {
        content: " *";
        color: #dc3545;
    }
    
    .form-control-color {
        height: 38px;
        width: 60px;
        padding: 5px;
    }
    
    .table th {
        font-weight: 600;
        color: #64748b;
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e5e7eb;
        padding: 12px 15px;
    }
    
    .table td {
        border-color: #f1f5f9;
        vertical-align: middle;
        padding: 15px;
    }
    
    .btn-group .btn {
        padding: 5px 10px;
        border-radius: 6px;
    }
    
    .badge.bg-light {
        color: #495057;
        border: 1px solid #dee2e6;
    }
    
    .smaller {
        font-size: 0.8rem;
    }
    
    /* Form Switch */
    .form-check-input:checked {
        background-color: #10b981;
        border-color: #10b981;
    }
    
    /* Icon Picker */
    .icon-item {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        margin: 5px;
        cursor: pointer;
        transition: all 0.2s;
        border: 2px solid transparent;
    }
    
    .icon-item:hover {
        background-color: #f0f9ff;
        border-color: #0ea5e9;
    }
    
    .icon-item.selected {
        background-color: #dbeafe;
        border-color: #3b82f6;
        color: #3b82f6;
    }
    
    /* Loading button */
    .btn-loading {
        position: relative;
        pointer-events: none;
        color: transparent !important;
    }
    
    .btn-loading:after {
        content: '';
        position: absolute;
        left: 50%;
        top: 50%;
        width: 20px;
        height: 20px;
        margin: -10px 0 0 -10px;
        border: 2px solid #fff;
        border-radius: 50%;
        border-right-color: transparent;
        animation: spin 0.6s linear infinite;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Toast */
    .toast-container {
        z-index: 1060;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .stat-card {
            padding: 15px;
        }
        
        .table-responsive {
            font-size: 0.9rem;
        }
        
        .btn-group {
            flex-direction: column;
            gap: 5px;
        }
        
        .modal-dialog {
            margin: 10px;
        }
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // CSRF Token
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    
    // Color picker sync for add modal
    const colorPicker = document.getElementById('color_picker');
    const colorText = document.getElementById('color_text');
    const colorHidden = document.getElementById('color_hidden');
    
    if (colorPicker && colorText) {
        colorPicker.addEventListener('input', function() {
            colorText.value = this.value;
            colorHidden.value = this.value;
        });
        
        colorText.addEventListener('input', function() {
            if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                colorPicker.value = this.value;
                colorHidden.value = this.value;
            }
        });
        
        // Set initial value
        colorHidden.value = colorPicker.value;
    }
    
    // Icon preview for add modal
    const iconInput = document.getElementById('iconInput');
    const iconPreview = document.getElementById('iconPreview');
    
    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function() {
            const iconClass = this.value.trim();
            iconPreview.className = iconClass ? `fas ${iconClass}` : 'fas fa-question';
        });
    }
    
    // Status Toggle
    const statusToggles = document.querySelectorAll('.status-toggle');
    statusToggles.forEach(toggle => {
        toggle.addEventListener('change', function() {
            const categoryId = this.getAttribute('data-id');
            const isActive = this.checked ? 1 : 0;
            
            fetch(`/admin/categories/${categoryId}/toggle-status`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status: isActive })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);
                } else {
                    this.checked = !this.checked;
                    showToast('error', data.message || 'Error updating status');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                this.checked = !this.checked;
                showToast('error', 'Error updating status');
            });
        });
    });
    
    // Delete Category
    const deleteButtons = document.querySelectorAll('.delete-category');
    deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
            const categoryId = this.getAttribute('data-id');
            const categoryName = this.getAttribute('data-name');
            
            if (confirm(`Are you sure you want to delete "${categoryName}"? This action cannot be undone.`)) {
                fetch(`/admin/categories/${categoryId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast('success', data.message);
                        // Remove the row from table
                        const row = this.closest('tr');
                        row.remove();
                        
                        // Update total count
                        updateCategoryCount();
                    } else {
                        showToast('error', data.message || 'Error deleting category');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('error', 'Error deleting category');
                });
            }
        });
    });
    
    // Add Form Submission (AJAX)
    const addForm = document.getElementById('addCategoryForm');
    if (addForm) {
        addForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const addBtn = document.getElementById('addCategoryBtn');
            
            // Get form data
            const formData = new FormData(this);
            const jsonData = {};
            formData.forEach((value, key) => {
                // Handle checkbox values
                if (key === 'is_active') {
                    jsonData[key] = value === '1' ? 1 : 0;
                } 
                // Handle parent_id null value
                else if (key === 'parent_id' && value === '') {
                    jsonData[key] = null;
                }
                // Handle order as integer
                else if (key === 'order') {
                    jsonData[key] = parseInt(value) || 0;
                }
                else {
                    jsonData[key] = value;
                }
            });
            
            // Use color from hidden input
            jsonData.color = document.getElementById('color_hidden').value;
            
            // Show loading
            addBtn.classList.add('btn-loading');
            
            fetch(this.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify(jsonData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showToast('success', data.message);
                    
                    // Close modal after delay
                    setTimeout(() => {
                        const addModal = bootstrap.Modal.getInstance(document.getElementById('addCategoryModal'));
                        addModal.hide();
                        
                        // Reset form
                        addForm.reset();
                        document.getElementById('color_hidden').value = '#3498db';
                        document.getElementById('iconPreview').className = 'fas fa-tag';
                        document.getElementById('color_picker').value = '#3498db';
                        document.getElementById('color_text').value = '#3498db';
                        
                        // Reload page after delay
                        setTimeout(() => {
                            location.reload();
                        }, 1000);
                    }, 1500);
                } else {
                    // Show validation errors
                    if (data.errors) {
                        displayAddFormErrors(data.errors);
                    } else {
                        showToast('error', data.message || 'Error creating category');
                    }
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('error', 'Error creating category');
            })
            .finally(() => {
                addBtn.classList.remove('btn-loading');
            });
        });
    }
    
    // Load Icons for Icon Picker
    const iconGrid = document.getElementById('iconGrid');
    if (iconGrid) {
        const icons = [
            'fa-tag', 'fa-shopping-cart', 'fa-utensils', 'fa-car', 'fa-home',
            'fa-heartbeat', 'fa-graduation-cap', 'fa-film', 'fa-plane',
            'fa-gift', 'fa-tshirt', 'fa-book', 'fa-gamepad', 'fa-music',
            'fa-wifi', 'fa-mobile-alt', 'fa-laptop', 'fa-tv', 'fa-bicycle',
            'fa-bus', 'fa-taxi', 'fa-train', 'fa-subway', 'fa-ship',
            'fa-hotel', 'fa-umbrella-beach', 'fa-mountain', 'fa-tree',
            'fa-dumbbell', 'fa-futbol', 'fa-basketball-ball', 'fa-baseball-ball',
            'fa-football-ball', 'fa-volleyball-ball', 'fa-swimming-pool',
            'fa-cocktail', 'fa-wine-glass-alt', 'fa-coffee', 'fa-pizza-slice',
            'fa-hamburger', 'fa-ice-cream', 'fa-cookie', 'fa-birthday-cake',
            'fa-chart-line', 'fa-chart-bar', 'fa-chart-pie', 'fa-calculator',
            'fa-wallet', 'fa-money-bill-wave', 'fa-credit-card', 'fa-university',
            'fa-piggy-bank', 'fa-hand-holding-usd', 'fa-exchange-alt'
        ];
        
        icons.forEach(icon => {
            const col = document.createElement('div');
            col.className = 'col-2 col-md-1 text-center';
            
            const iconItem = document.createElement('div');
            iconItem.className = 'icon-item';
            iconItem.innerHTML = `<i class="fas ${icon} fa-lg"></i>`;
            iconItem.title = icon;
            
            iconItem.addEventListener('click', function() {
                // Remove previous selection
                document.querySelectorAll('.icon-item.selected').forEach(item => {
                    item.classList.remove('selected');
                });
                
                // Add selection to clicked icon
                this.classList.add('selected');
                
                // Set icon value
                const iconValue = this.querySelector('i').className
                    .replace('fas ', '')
                    .replace(' fa-lg', '');
                
                // Set in active form
                const activeModal = document.querySelector('.modal.show');
                if (activeModal) {
                    const iconInput = activeModal.querySelector('input[name="icon"]');
                    const iconPreview = activeModal.querySelector('.input-group-text i');
                    
                    if (iconInput) {
                        iconInput.value = iconValue;
                    }
                    if (iconPreview) {
                        iconPreview.className = `fas ${iconValue}`;
                    }
                }
                
                // Close modal
                const iconModal = bootstrap.Modal.getInstance(document.getElementById('iconPickerModal'));
                if (iconModal) {
                    iconModal.hide();
                }
            });
            
            col.appendChild(iconItem);
            iconGrid.appendChild(col);
        });
    }
    
    // Helper Functions
    function showToast(type, message) {
        const toastEl = type === 'success' ? document.getElementById('successToast') : document.getElementById('errorToast');
        const toastBody = toastEl.querySelector('.toast-body');
        
        toastBody.textContent = message;
        
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    }
    
    function updateCategoryCount() {
        // This function can be implemented to update count via AJAX
        // For now, just show message
        console.log('Category count updated');
    }
    
    function displayAddFormErrors(errors) {
        // Clear previous errors
        const errorElements = document.querySelectorAll('#addCategoryModal .invalid-feedback');
        errorElements.forEach(el => {
            el.textContent = '';
            const input = el.previousElementSibling;
            if (input) {
                input.classList.remove('is-invalid');
            }
        });
        
        // Display new errors
        for (const field in errors) {
            const input = document.querySelector(`#addCategoryModal [name="${field}"]`);
            const errorEl = document.getElementById(`${field}Error`);
            
            if (input && errorEl) {
                input.classList.add('is-invalid');
                errorEl.textContent = errors[field][0];
            }
        }
    }
});
</script>

@endsection