<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManagerEmployeeController extends Controller
{
    /**
     * Show all employees
     */
    public function index()
    {
        $employees = User::where('role', 'employee')->latest()->get();
        return view('manager.employees.index', compact('employees'));
    }

    /**
     * Show create employee form
     */
    public function create()
    {
        return view('manager.employees.create');
    }

    /**
     * Store new employee
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'employee',
        ]);

        return redirect()
            ->route('manager.employees.index')
            ->with('success', 'Employee created successfully.');
    }

    /**
     * Show edit employee form
     */
    public function edit(User $employee)
    {
        if ($employee->role !== 'employee') {
            abort(403);
        }

        return view('manager.employees.edit', compact('employee'));
    }

    /**
     * Update employee data
     */
    public function update(Request $request, User $employee)
    {
        if ($employee->role !== 'employee') {
            abort(403);
        }

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . $employee->id,
            'password' => 'nullable|min:6',
        ]);

        $data = [
            'name'  => $validated['name'],
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $employee->update($data);

        return redirect()
            ->route('manager.employees.index')
            ->with('success', 'Employee updated successfully.');
    }
}
