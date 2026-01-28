<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpenseCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display categories with filtering options
     */
    public function index(Request $request)
    {
        $query = ExpenseCategory::with('parent');
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('is_active', $request->status == 'active' ? 1 : 0);
        }
        
        // Filter by type
        if ($request->has('type') && $request->type != 'all') {
            $query->where('type', $request->type);
        }
        
        // Filter by parent
        if ($request->has('parent_id') && $request->parent_id != 'all') {
            if ($request->parent_id == 'none') {
                $query->whereNull('parent_id');
            } else {
                $query->where('parent_id', $request->parent_id);
            }
        }
        
        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $categories = $query->orderBy('type')
                            ->orderBy('order')
                            ->orderBy('name')
                            ->paginate(15);
        
        // Statistics
        $totalCategories = ExpenseCategory::count();
        $activeCategories = ExpenseCategory::where('is_active', 1)->count();
        $inactiveCategories = ExpenseCategory::where('is_active', 0)->count();
        
        // Additional stats
        $stats = [
            'expense' => ExpenseCategory::where('type', 'expense')->count(),
            'income' => ExpenseCategory::where('type', 'income')->count(),
            'main_categories' => ExpenseCategory::whereNull('parent_id')->count(),
            'sub_categories' => ExpenseCategory::whereNotNull('parent_id')->count(),
        ];
        
        // For filters dropdown
        $parentCategories = ExpenseCategory::whereNull('parent_id')
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.index', compact(
            'categories',
            'totalCategories',
            'activeCategories',
            'inactiveCategories',
            'stats',
            'parentCategories'
        ));
    }

    /**
     * Show the form for creating a new category
     */
    public function create()
    {
        // Get parent categories (only main categories)
        $parents = ExpenseCategory::whereNull('parent_id')
            ->where('is_active', 1)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.create', compact('parents'));
    }

    /**
     * Store a newly created category
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'type' => 'required|in:income,expense',
            'color' => 'required|string|max:7',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'parent_id' => [
                'nullable',
                'exists:expense_categories,id',
            ]
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'Category name already exists',
            'type.required' => 'Please select category type',
            'color.required' => 'Color is required',
            'parent_id.exists' => 'Selected parent category does not exist',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Please fix the errors below.'
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            DB::beginTransaction();
            
            $category = ExpenseCategory::create([
                'name' => $request->name,
                'type' => $request->type,
                'color' => $request->color,
                'icon' => $request->icon ?? 'fa-tag',
                'description' => $request->description,
                'is_active' => $request->boolean('is_active'),
                'order' => $request->order ?? 0,
                'parent_id' => $request->parent_id ?: null,
                'created_by' => Auth::id(),
                'updated_by' => Auth::id()
            ]);
            
            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category created successfully!',
                    'category' => $category
                ]);
            }
            
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category created successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create category. Error: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create category. Error: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified category
     */
    public function show($id)
    {
        $category = ExpenseCategory::with(['parent', 'children', 'creator', 'updater'])
            ->findOrFail($id);
        
        // Get related statistics
        $stats = [
            'children_count' => $category->children()->count(),
            'active_children' => $category->children()->where('is_active', 1)->count(),
        ];
        
        return view('admin.categories.show', compact('category', 'stats'));
    }

    /**
     * Show the form for editing the specified category
     */
    public function edit($id)
    {
        $category = ExpenseCategory::findOrFail($id);
        
        // Get parent categories excluding current category and its children
        $parents = ExpenseCategory::whereNull('parent_id')
            ->where('id', '!=', $id)
            ->where(function($query) use ($category) {
                // Prevent selecting child categories as parent
                $query->whereNotIn('id', function($q) use ($category) {
                    $q->select('id')
                      ->from('expense_categories')
                      ->where('parent_id', $category->id);
                });
            })
            ->where('is_active', 1)
            ->orderBy('type')
            ->orderBy('name')
            ->get();
        
        return view('admin.categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified category
     */
    public function update(Request $request, $id)
    {
        $category = ExpenseCategory::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('expense_categories')->ignore($id),
            ],
            'type' => 'required|in:income,expense',
            'color' => 'required|string|max:7',
            'icon' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
            'order' => 'nullable|integer|min:0',
            'parent_id' => [
                'nullable',
                'exists:expense_categories,id',
                function ($attribute, $value, $fail) use ($id) {
                    // Prevent setting parent as itself
                    if ($value == $id) {
                        $fail('Category cannot be its own parent.');
                    }
                    
                    // Prevent circular dependency (parent of parent check)
                    if ($value) {
                        $parent = ExpenseCategory::find($value);
                        if ($parent && $parent->parent_id == $id) {
                            $fail('Cannot set category as parent of its own parent.');
                        }
                    }
                }
            ]
        ], [
            'name.required' => 'Category name is required',
            'name.unique' => 'Category name already exists',
            'type.required' => 'Please select category type',
            'color.required' => 'Color is required',
            'parent_id.exists' => 'Selected parent category does not exist',
        ]);

        if ($validator->fails()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'errors' => $validator->errors(),
                    'message' => 'Please fix the errors below.'
                ], 422);
            }
            
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            DB::beginTransaction();
            
            $category->update([
                'name' => $request->name,
                'type' => $request->type,
                'color' => $request->color,
                'icon' => $request->icon,
                'description' => $request->description,
                'is_active' => $request->boolean('is_active'),
                'order' => $request->order ?? 0,
                'parent_id' => $request->parent_id ?: null,
                'updated_by' => Auth::id()
            ]);
            
            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category updated successfully!',
                    'category' => $category
                ]);
            }
            
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category updated successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update category. Error: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update category. Error: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified category
     */
    public function destroy(Request $request, $id)
    {
        $category = ExpenseCategory::findOrFail($id);
        
        // Check if category has sub-categories
        if ($category->children()->count() > 0) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot delete category. It has sub-categories.'
                ], 400);
            }
            
            return redirect()->back()
                ->with('error', 'Cannot delete category. It has sub-categories.');
        }
        
        try {
            $category->delete();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Category deleted successfully!'
                ]);
            }
            
            return redirect()->route('admin.categories.index')
                ->with('success', 'Category deleted successfully!');
                
        } catch (\Exception $e) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete category. Error: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Failed to delete category. Error: ' . $e->getMessage());
        }
    }

    /**
     * Toggle category status (AJAX request)
     */
    public function toggleStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|boolean'
        ]);
        
        $category = ExpenseCategory::findOrFail($id);
        
        $category->update([
            'is_active' => $request->status,
            'updated_by' => Auth::id()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $category->is_active
        ]);
    }

    /**
     * Get categories by type for dropdown (AJAX)
     */
    public function getByType(Request $request)
    {
        $categories = ExpenseCategory::where('type', $request->type)
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();
        
        return response()->json([
            'success' => true,
            'categories' => $categories
        ]);
    }

    /**
     * Bulk actions (delete, activate, deactivate)
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'ids' => 'required|array',
            'ids.*' => 'exists:expense_categories,id'
        ]);
        
        $ids = $request->ids;
        $action = $request->action;
        
        try {
            DB::beginTransaction();
            
            switch ($action) {
                case 'delete':
                    // Check if any category has children
                    $hasChildren = ExpenseCategory::whereIn('id', $ids)
                        ->whereHas('children')
                        ->exists();
                        
                    if ($hasChildren) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Cannot delete categories that have sub-categories.'
                        ], 400);
                    }
                    
                    ExpenseCategory::whereIn('id', $ids)->delete();
                    $message = 'Categories deleted successfully!';
                    break;
                    
                case 'activate':
                    ExpenseCategory::whereIn('id', $ids)->update([
                        'is_active' => 1,
                        'updated_by' => Auth::id()
                    ]);
                    $message = 'Categories activated successfully!';
                    break;
                    
                case 'deactivate':
                    ExpenseCategory::whereIn('id', $ids)->update([
                        'is_active' => 0,
                        'updated_by' => Auth::id()
                    ]);
                    $message = 'Categories deactivated successfully!';
                    break;
            }
            
            DB::commit();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => $message
                ]);
            }
            
            return redirect()->back()
                ->with('success', $message);
                
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to perform bulk action. Error: ' . $e->getMessage()
                ], 500);
            }
            
            return redirect()->back()
                ->with('error', 'Failed to perform bulk action. Error: ' . $e->getMessage());
        }
    }

    /**
     * Reorder categories
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|exists:expense_categories,id',
            'items.*.order' => 'required|integer|min:0'
        ]);
        
        try {
            DB::beginTransaction();
            
            foreach ($request->items as $item) {
                ExpenseCategory::where('id', $item['id'])->update([
                    'order' => $item['order'],
                    'updated_by' => Auth::id()
                ]);
            }
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order'
            ], 500);
        }
    }
}