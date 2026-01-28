<?php
// app/Http/Controllers/Employee/EmployeeDashboardController.php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class EmployeeDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:employee']);
    }

    public function index()
    {
        return view('employee.dashboard');
    }
}