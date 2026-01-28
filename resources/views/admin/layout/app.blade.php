<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
   <title>@yield('page-title','Admin | Expense Management System')</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
 @yield('styles')   {{-- 🔥 REQUIRED --}}
    <style>
        body{
            margin:0;
            background:#f1f5f9;
            font-family:'Segoe UI', Arial, sans-serif;
            color:#1e293b;
        }

        /* ================= SIDEBAR ================= */
        .sidebar{
            width:260px;
            height:100vh;
            position:fixed;
            left:0;
            top:0;
            background:#1e293b;
            padding:20px;
            color:#e5e7eb;
            overflow-y:auto;
        }

        .brand{
            font-size:18px;
            font-weight:700;
            color:#ffffff;
            margin-bottom:30px;
            line-height:1.4;
        }

        .brand small{
            font-size:12px;
            color:#cbd5e1;
        }

        .section-title{
            font-size:11px;
            text-transform:uppercase;
            color:#94a3b8;
            margin:22px 0 8px;
            letter-spacing:0.8px;
        }

        .nav-link{
            color:#e5e7eb;
            padding:10px 14px;
            margin-bottom:6px;
            border-radius:6px;
            display:flex;
            align-items:center;
            gap:10px;
            font-size:14px;
            text-decoration:none;
            transition:0.2s;
        }

        .nav-link:hover,
        .nav-link.active{
            background:#334155;
            color:#ffffff;
        }

        .nav-link i{
            width:18px;
            text-align:center;
        }

        /* ================= CONTENT ================= */
        .content{
            margin-left:260px;
            min-height:100vh;
        }

        /* ================= TOPBAR ================= */
        .topbar{
            background:#ffffff;
            padding:14px 25px;
            border-bottom:1px solid #e5e7eb;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .page-title h4{
            margin:0;
            font-size:18px;
            font-weight:600;
        }

        .page-title small{
            font-size:13px;
            color:#64748b;
        }

        /* ================= PAGE CONTENT ================= */
        .page-content{
            padding:25px;
        }

        /* ================= COMMON CARD ================= */
        .stat-card{
            background:#ffffff;
            border:1px solid #e5e7eb;
            border-radius:10px;
            padding:18px;
            box-shadow:0 4px 10px rgba(0,0,0,0.04);
        }

        /* ================= MOBILE ================= */
        @media(max-width:768px){
            .sidebar{left:-260px}
            .sidebar.active{left:0}
            .content{margin-left:0}
        }
    </style>
</head>
<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar" id="sidebar">

    <div class="brand">
        Expense Management<br>
        <small>Admin Panel</small>
    </div>

    <!-- Dashboard -->
    <a href="{{ route('admin.dashboard') }}"
       class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <!-- User Management -->
    <div class="section-title">User Management</div>
    <a href="{{ route('admin.users.index') }}" class="nav-link">
        <i class="fa-solid fa-users"></i> Users
    </a>
    

    <!-- Department -->
    <div class="section-title">Department Management</div>
    <a href="{{ route('admin.departments.index') }}" class="nav-link">
        <i class="fa-solid fa-building"></i> Departments
    </a>
<!-- Expense Setup -->
    <div class="section-title">Expense Setup</div>
    <a href="{{ route('admin.categories.index') }}" class="nav-link">
        <i class="fa-solid fa-tags"></i> Expense Categories
    </a>

   

    <!-- Expense Monitoring -->
    <div class="section-title">Expense Monitoring</div>
    <a href="{{ route('admin.expenses.index') }}" class="nav-link">
        <i class="fa-solid fa-file-invoice-dollar"></i> All Expenses
    </a>
    <a href="#" class="nav-link">
        <i class="fa-solid fa-clock"></i> Pending Expenses
    </a>
    <a href="#" class="nav-link">
        <i class="fa-solid fa-circle-check"></i> Approved Expenses
    </a>

    <!-- Reports -->
    <div class="section-title">Reports & Analytics</div>
    <a href="{{ route('admin.reports.monthly') }}" class="nav-link">
        <i class="fa-solid fa-chart-line"></i> Monthly Reports
    </a>
    <a href="{{ route('admin.reports.categoryWise') }}" class="nav-link">
        <i class="fa-solid fa-chart-pie"></i> Category-wise Report
    </a>
    <a href="{{ route('admin.reports.export.index') }}" class="nav-link">
        <i class="fa-solid fa-file-pdf"></i> Export PDF / Excel
    </a>

    <!-- Company -->
    <div class="section-title">Company</div>

<a href="{{ route('admin.settings.company-profile') }}" class="nav-link">
    <i class="fa-solid fa-building"></i> Company Profile
</a>

</div>

<!-- ================= CONTENT ================= -->
<div class="content">

    <!-- ================= TOPBAR ================= -->
    <div class="topbar">
        <div class="page-title">
            <h4>@yield('page-title','Dashboard')</h4>
            <small>@yield('page-subtitle','Expense Management System')</small>
        </div>

        <div class="d-flex align-items-center gap-3">

            @auth('admin')
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown">

                    <span class="badge bg-primary rounded-circle p-2">
                        {{ strtoupper(substr(auth('admin')->user()->name,0,1)) }}
                    </span>

                    <span class="fw-semibold">
                        {{ auth('admin')->user()->name }}
                    </span>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li>
                        <a class="dropdown-item" href="{{ route('admin.profile.index') }}">
                            <i class="fa-solid fa-user me-2"></i> My Profile
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth

            <!-- Mobile Toggle -->
            <button class="btn btn-light d-md-none" id="menuToggle">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </div>

    <!-- ================= PAGE CONTENT ================= -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('menuToggle')?.addEventListener('click',()=>{
        document.getElementById('sidebar').classList.toggle('active');
    });
</script>
@yield('scripts')  {{-- 🔥 IMPORTANT --}}
</body>
</html>
