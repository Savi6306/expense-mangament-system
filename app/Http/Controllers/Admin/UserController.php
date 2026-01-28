<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of users with role filtering
     */
    public function index(Request $request)
    {
        // Get search and filter parameters
        $search = $request->get('search');
        $role = $request->get('role');
        
        // Build query
        $query = User::query();
        
        // Apply search filter
        if ($search) {
            $query->where('email', 'like', "%{$search}%");
        }
        
        // Apply role filter
        if ($role && in_array($role, ['admin', 'manager', 'employee'])) {
            $query->where('role', $role);
        }
        
        // Paginate results
        $users = $query->orderBy('id', 'desc')->paginate(15);
        
        // Get statistics
        $stats = [
            'total' => User::count(),
            'admins' => User::where('role', 'admin')->count(),
            'managers' => User::where('role', 'manager')->count(),
            'employees' => User::where('role', 'employee')->count(),
            'active' => User::where('is_active', true)->count(),
        ];
        
        return view('admin.users.index', compact('users', 'search', 'role', 'stats'));
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        return view('admin.users.create');
    }

    // UserController.php में store() method update करें
public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255', // ADD THIS
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:8|confirmed',
        'role' => 'required|in:admin,manager,employee',
    ]);

    $user = User::create([
        'name' => $validated['name'], // ADD THIS
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
        'role' => $validated['role'],
    ]);

    return redirect()->route('admin.users.index')
        ->with('success', ucfirst($validated['role']) . ' user created successfully.');
}

 public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }
// update() method भी update करें
public function update(Request $request, User $user)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255', // ADD THIS
        'email' => [
            'required',
            'email',
            Rule::unique('users')->ignore($user->id)
        ],
        'password' => 'nullable|min:8|confirmed',
        'role' => 'required|in:admin,manager,employee',
    ]);

    $user->name = $validated['name']; // ADD THIS
    $user->email = $validated['email'];
    $user->role = $validated['role'];
    
    // Update password only if provided
    if (!empty($validated['password'])) {
        $user->password = Hash::make($validated['password']);
    }
    
    $user->save();

    return redirect()->route('admin.users.index')
        ->with('success', 'User updated successfully.');
}
    
    /**
     * Remove the specified user
     */
    public function destroy(User $user)
    {
        // Prevent deleting last admin
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Cannot delete the last admin user.');
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully.');
    }

    /**
     * Toggle user active status
     */
    public function toggleStatus(User $user)
    {
        // Prevent deactivating last admin
        if ($user->role === 'admin' && !$user->is_active && User::where('role', 'admin')->where('is_active', true)->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot deactivate the last active admin.'
            ]);
        }
        
        $user->is_active = !$user->is_active;
        $user->save();
        
        return response()->json([
            'success' => true,
            'is_active' => $user->is_active,
            'message' => 'User status updated successfully.'
        ]);
    }
}