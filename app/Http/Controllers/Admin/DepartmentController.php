<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User; 
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DepartmentController extends Controller
{
    /**
     * Display all departments
     */
    public function index(Request $request)
    {
        $query = Department::with(['parent', 'head'])
            ->withCount('employees')
            ->latest();
        
        // Search
        if ($request->has('search') && $request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('code', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        // Sorting
        if ($request->has('sort')) {
            $direction = $request->direction == 'asc' ? 'asc' : 'desc';
            $sortableColumns = [
                'name', 'code', 'status', 'employee_count', 'created_at'
            ];
            
            if (in_array($request->sort, $sortableColumns)) {
                if ($request->sort == 'employee_count') {
                    $query->orderBy('employees_count', $direction);
                } else {
                    $query->orderBy($request->sort, $direction);
                }
            }
        }
        
        $perPage = $request->per_page ?? 10;
        $departments = $query->paginate($perPage);
        
        // Statistics
        $stats = [
            'total_departments' => Department::count(),
            'active_departments' => Department::where('status', 'active')->count(),
            'inactive_departments' => Department::where('status', 'inactive')->count(),
            'planned_departments' => Department::where('status', 'planned')->count(),
            'total_employees' => User::count(),
            'last_updated' => Department::max('updated_at') 
                ? Carbon::parse(Department::max('updated_at'))->diffForHumans() 
                : 'Never',
        ];
        
        return view('admin.departments.index', compact('departments', 'stats'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        // Get active departments for parent selection
        $parentDepartments = Department::active()
            ->orderBy('name')
            ->get();
        
        // Get users for department head selection
        $users = User::orderBy('name')
            ->get();
        
        // Get recent departments for sidebar
        $recentDepartments = Department::latest()
            ->take(5)
            ->get();
        
        return view('admin.departments.create', compact('parentDepartments', 'users', 'recentDepartments'));
    }
    
    /**
     * Store new department
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'code' => 'nullable|string|max:10|unique:departments,code',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'status' => 'required|in:active,inactive,planned',
            'parent_id' => 'nullable|exists:departments,id',
            'head_id' => 'nullable|exists:users,id',
            'order' => 'nullable|integer|min:0',
        ]);
        
        // If code is not provided, generate one
        if (empty($validated['code'])) {
            $validated['code'] = Department::generateDepartmentCode($validated['name']);
        }
        
        // Set default icon if not provided
        if (empty($validated['icon'])) {
            $validated['icon'] = 'fa-building';
        }
        
        // Set default color if not provided
        if (empty($validated['color'])) {
            $validated['color'] = '#3498db';
        }
        
        // Set order if not provided
        if (empty($validated['order'])) {
            $validated['order'] = 0;
        }
        
        // Add created_by
        $validated['created_by'] = auth()->id();
        $validated['updated_by'] = auth()->id();
        
        $department = Department::create($validated);
        
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department created successfully.');
    }

    // DepartmentController.php में edit method

public function edit(Department $department)
{
    // Get active departments for parent selection (excluding current department and its descendants)
    $parentDepartments = Department::active()
        ->where('id', '!=', $department->id)
        ->whereNotIn('id', $department->getAllDescendantIds())
        ->orderBy('name')
        ->get();
    
    // Get users for department head selection
    $users = User::orderBy('name')
        ->get();
    
    // Get recent departments for sidebar (excluding current)
    $recentDepartments = Department::latest()
        ->where('id', '!=', $department->id)
        ->take(5)
        ->get();
    
    // Load counts for statistics
    $department->loadCount(['employees', 'children']);
    
    return view('admin.departments.edit', compact('department', 'parentDepartments', 'users', 'recentDepartments'));
}

    /**
     * Update department
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'code' => 'nullable|string|max:10|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'color' => 'nullable|string|max:7',
            'status' => 'required|in:active,inactive,planned',
            'parent_id' => 'nullable|exists:departments,id',
            'head_id' => 'nullable|exists:users,id',
            'order' => 'nullable|integer|min:0',
        ]);
        
        // Check if department is being set as its own parent
        if (!empty($validated['parent_id']) && $validated['parent_id'] == $department->id) {
            return back()->withErrors(['parent_id' => 'A department cannot be its own parent.'])->withInput();
        }
        
        // Update updated_by
        $validated['updated_by'] = auth()->id();
        
        $department->update($validated);
        
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department updated successfully.');
    }

    /**
     * Delete department
     */
    public function destroy(Department $department)
    {
        // Check if department has employees
        if ($department->employees()->exists()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Cannot delete department that has employees. Please reassign employees first.');
        }
        
        // Check if department has children
        if ($department->children()->exists()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Cannot delete department that has child departments. Please reassign or delete child departments first.');
        }
        
        $department->delete();
        
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }

    /**
     * Export departments
     */
   
public function export(Request $request)
{
    // ✅ default format
    $format = $request->get('format', 'csv');

    // ✅ default columns (IMPORTANT)
    $columns = $request->get('columns', [
        'name',
        'code',
        'description',
        'status',
        'employee_count',
    ]);

    if ($format !== 'csv') {
        abort(400, 'Only CSV format supported');
    }

    // ✅ Load employee count safely
    $departments = Department::withCount('employees')->get();

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename=departments.csv',
    ];

    $callback = function () use ($departments, $columns) {
        $file = fopen('php://output', 'w');

        // ✅ Excel UTF-8 support
        fwrite($file, "\xEF\xBB\xBF");

        // CSV header row
        fputcsv($file, $columns);

        foreach ($departments as $dept) {
            $row = [];

            foreach ($columns as $col) {
                switch ($col) {

                    case 'employee_count':
                        $row[] = $dept->employees_count ?? 0;
                        break;

                    case 'status':
                        $row[] = ucfirst($dept->status);
                        break;

                    default:
                        // prevent undefined property errors
                        $row[] = $dept->$col ?? '';
                }
            }

            fputcsv($file, $row);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    /**
     * Export to CSV
     */
    private function exportToCSV($departments, $columns)
    {
        $fileName = 'departments_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        
        $callback = function() use ($departments, $columns) {
            $file = fopen('php://output', 'w');
            
            // CSV Header
            $csvHeaders = [];
            foreach ($columns as $column) {
                $csvHeaders[] = ucwords(str_replace('_', ' ', $column));
            }
            $csvHeaders[] = 'Created At';
            fputcsv($file, $csvHeaders);
            
            // CSV Data
            foreach ($departments as $department) {
                $row = [];
                foreach ($columns as $column) {
                    if ($column === 'employee_count') {
                        $row[] = $department->employees_count;
                    } else {
                        $row[] = $department->$column ?? '';
                    }
                }
                $row[] = $department->created_at->format('Y-m-d H:i:s');
                fputcsv($file, $row);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Export to Excel (simplified - you can use Laravel Excel package for better implementation)
     */
    private function exportToExcel($departments, $columns)
    {
        // For now, we'll return CSV with Excel headers
        return $this->exportToCSV($departments, $columns);
    }

    /**
     * Bulk actions
     */
    public function bulkActions(Request $request)
    {
        $request->validate([
            'action' => 'required|string|in:activate,deactivate,delete',
            'ids'    => 'required|array',
            'ids.*'  => 'exists:departments,id',
        ]);
        
        $departments = Department::whereIn('id', $request->ids)->get();
        
        switch ($request->action) {
            case 'delete':
                $deleted = 0;
                $errors = [];
                
                foreach ($departments as $department) {
                    if ($department->canBeDeleted()) {
                        $department->delete();
                        $deleted++;
                    } else {
                        $errors[] = "Department '{$department->name}' cannot be deleted (has employees or children).";
                    }
                }
                
                if (count($errors) > 0) {
                    return response()->json([
                        'status' => 'warning',
                        'message' => "{$deleted} departments deleted. Some departments could not be deleted.",
                        'errors' => $errors
                    ]);
                }
                
                $message = 'Departments deleted successfully.';
                break;
                
            case 'deactivate':
                Department::whereIn('id', $request->ids)->update(['status' => 'inactive']);
                $message = 'Departments deactivated successfully.';
                break;
                
            case 'activate':
                Department::whereIn('id', $request->ids)->update(['status' => 'active']);
                $message = 'Departments activated successfully.';
                break;
                
            default:
                return response()->json([
                    'status' => 'error',
                    'message' => 'Invalid action.'
                ]);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => $message
        ]);
    }

    // DepartmentController.php में show method add करें

public function show(Department $department)
{
    // Load all relationships with counts
    $department->load([
        'parent',
        'head',
        'children' => function($query) {
            $query->orderBy('order')->orderBy('name');
        },
        'employees' => function($query) {
            $query->orderBy('name');
        }
    ]);
    
    // Load counts
    $department->loadCount(['employees', 'children']);
    
    // Load createdBy user if exists
    if ($department->created_by) {
        $department->load('createdBy');
    }
    
    return view('admin.departments.show', compact('department'));
}

    /**
     * Get department tree for API
     */
    public function tree(Request $request)
    {
        $excludeId = $request->get('exclude');
        $tree = Department::getTree($excludeId);
        
        return response()->json([
            'status' => 'success',
            'data' => $tree
        ]);
    }

    /**
     * Get department statistics for API
     */
    public function statistics()
    {
        $stats = Department::getStatistics();
        
        return response()->json([
            'status' => 'success',
            'data' => $stats
        ]);
    }

    /**
     * Restore soft deleted department
     */
    public function restore($id)
    {
        $department = Department::withTrashed()->findOrFail($id);
        
        if (!$department->trashed()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Department is not deleted.');
        }
        
        $department->restore();
        
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department restored successfully.');
    }

    /**
     * Force delete department
     */
    public function forceDelete($id)
    {
        $department = Department::withTrashed()->findOrFail($id);
        
        if (!$department->trashed()) {
            return redirect()
                ->route('admin.departments.index')
                ->with('error', 'Department must be soft deleted first.');
        }
        
        $department->forceDelete();
        
        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department permanently deleted.');
    }

    /**
     * Show trashed departments
     */
    public function trashed(Request $request)
    {
        $departments = Department::onlyTrashed()
            ->latest()
            ->paginate(10);
        
        return view('admin.departments.trashed', compact('departments'));
    }

    /**
     * Validate department code uniqueness
     */
    public function validateCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:10',
            'id' => 'nullable|exists:departments,id'
        ]);
        
        $query = Department::where('code', $request->code);
        
        if ($request->has('id')) {
            $query->where('id', '!=', $request->id);
        }
        
        $exists = $query->exists();
        
        return response()->json([
            'valid' => !$exists,
            'message' => $exists ? 'Department code already exists.' : 'Code is available.'
        ]);
    }
}