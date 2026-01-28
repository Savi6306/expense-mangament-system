@extends('admin.layout.app')

@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update category details')

@section('content')

<div class="card">
    <div class="card-header">
        <h5 class="card-title">
            <i class="fas fa-edit me-2"></i>Edit Category
        </h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.categories.update', $category->id) }}" class="needs-validation" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <!-- Category Name -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Category Name <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="fas fa-heading"></i>
                        </span>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                               placeholder="Enter category name" required value="{{ old('name', $category->name) }}">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Type -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Type <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="">Select Type</option>
                        <option value="expense" {{ old('type', $category->type) == 'expense' ? 'selected' : '' }}>Expense</option>
                        <option value="income" {{ old('type', $category->type) == 'income' ? 'selected' : '' }}>Income</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Icon with preview -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Icon</label>
                    <div class="input-group">
                        <span class="input-group-text">
                            <i id="icon-preview" class="fas {{ old('icon', $category->icon) }}"></i>
                        </span>
                        <input type="text" name="icon" id="icon-input" 
                               class="form-control @error('icon') is-invalid @enderror" 
                               placeholder="fa-tag" value="{{ old('icon', $category->icon) }}">
                        <button type="button" class="btn btn-outline-secondary" 
                                data-bs-toggle="tooltip" title="Browse icons" onclick="openIconBrowser()">
                            <i class="fas fa-icons"></i>
                        </button>
                    </div>
                    <small class="text-muted">FontAwesome class name (e.g., fa-car, fa-home)</small>
                    @error('icon')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Color picker with preview -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Color <span class="text-danger">*</span></label>
                    <div class="d-flex align-items-center">
                        <div class="color-preview me-3 rounded" 
                             style="width: 40px; height: 40px; background-color: {{ old('color', $category->color) }};"></div>
                        <input type="color" name="color" 
                               class="form-control form-control-color @error('color') is-invalid @enderror" 
                               value="{{ old('color', $category->color) }}" title="Choose color">
                    </div>
                    @error('color')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Parent Category -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Parent Category</label>
                    <select name="parent_id" class="form-select @error('parent_id') is-invalid @enderror">
                        <option value="">-- No Parent (Main Category) --</option>
                        @foreach($parents as $p)
                            <option value="{{ $p->id }}" {{ old('parent_id', $category->parent_id) == $p->id ? 'selected' : '' }}>
                                {{ $p->name }} ({{ ucfirst($p->type) }})
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Order -->
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Display Order</label>
                    <input type="number" name="order" 
                           class="form-control @error('order') is-invalid @enderror" 
                           value="{{ old('order', $category->order) }}" min="0">
                    <small class="text-muted">Lower number appears first</small>
                    @error('order')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="col-12">
                    <label class="form-label fw-semibold">Description</label>
                    <textarea name="description" rows="3" 
                              class="form-control @error('description') is-invalid @enderror" 
                              placeholder="Optional description">{{ old('description', $category->description) }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_active" 
                               value="1" id="flexSwitchCheckChecked" {{ old('is_active', $category->is_active) ? 'checked' : '' }}>
                        <label class="form-check-label fw-semibold" for="flexSwitchCheckChecked">
                            Active Category
                        </label>
                    </div>
                    <small class="text-muted">Inactive categories won't appear in dropdowns</small>
                </div>
            </div>

            <div class="mt-4 pt-3 border-top">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-2"></i>Update Category
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary ms-2">
                    <i class="fas fa-arrow-left me-2"></i>Back to List
                </a>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Icon preview update
    const iconInput = document.getElementById('icon-input');
    const iconPreview = document.getElementById('icon-preview');
    
    if (iconInput && iconPreview) {
        iconInput.addEventListener('input', function() {
            const iconClass = this.value.trim();
            iconPreview.className = iconClass ? `fas ${iconClass}` : 'fas fa-question';
        });
        
        // Trigger initial preview
        iconInput.dispatchEvent(new Event('input'));
    }

    // Color preview update
    const colorInput = document.querySelector('input[name="color"]');
    const colorPreview = document.querySelector('.color-preview');
    
    if (colorInput && colorPreview) {
        colorInput.addEventListener('input', function() {
            colorPreview.style.backgroundColor = this.value;
        });
    }

    // Form validation
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

function openIconBrowser() {
    // You can implement FontAwesome icon picker here
    // For now, just show a message
    alert('Icon browser would open here. You can use FontAwesome icon classes.');
}
</script>
@endpush

<style>
.color-preview {
    border: 1px solid #dee2e6;
    cursor: pointer;
}
.form-control-color {
    height: 45px;
    padding: 0.375rem;
}
.input-group-text i {
    min-width: 20px;
}
</style>