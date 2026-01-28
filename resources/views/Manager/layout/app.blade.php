<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Panel | Expense Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f5f6fa;
            overflow-x: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 240px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #212529;
            color: #fff;
        }

        .sidebar h4 {
            padding: 20px;
            margin: 0;
            text-align: center;
            background-color: #1c1f23;
            font-weight: bold;
        }

        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 20px;
            font-size: 15px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: #343a40;
            color: #fff;
        }

        /* Main content */
        .main-content {
            margin-left: 240px;
            padding: 25px;
        }

        /* Navbar */
        .top-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 10px 25px;
            margin-left: 240px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <h4>Manager Panel</h4>

    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a href="{{ route('manager.dashboard') }}" class="nav-link active">
                Dashboard
            </a>
        </li>
 
        <li class="nav-item">
            <a href="{{ route('manager.expenses.approvals') }}" class="nav-link">
                Expense Approvals
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('manager.reports.index') }}" class="nav-link">
                Reports
            </a>
        </li>

        <li class="nav-item">
            <a href="{{ route('manager.employees.index') }}" class="nav-link">
                 Employee Management
            </a>
        </li>
    </ul>
</div>

<!-- Top Navbar -->
<nav class="top-navbar d-flex justify-content-between align-items-center px-4">
    
    <div>
        <span class="fw-semibold">
            Welcome, {{ auth()->user()->name }}
        </span>
    </div>

    <div class="d-flex align-items-center gap-3">
        
        <!-- Profile Link -->
        <a href="{{ route('manager.profile.edit') }}" class="btn btn-outline-primary btn-sm">
            My Profile
        </a>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-danger btn-sm">
                Logout
            </button>
        </form>

    </div>

</nav>


<!-- Main Content -->
<div class="main-content">
    @yield('content')
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
