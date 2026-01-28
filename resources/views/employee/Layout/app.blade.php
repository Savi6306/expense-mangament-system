<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Employee | Expense Management System')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

    @stack('styles')
    
    <style>
        body {
            margin: 0;
            background: #f1f5f9;
            font-family: 'Segoe UI', Arial, sans-serif;
            color: #1e293b;
        }

        /* ================= SIDEBAR ================= */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: #1e293b;
            padding: 20px;
            color: #e5e7eb;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }

        .brand {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 30px;
            line-height: 1.4;
            padding-bottom: 15px;
            border-bottom: 1px solid #334155;
        }

        .brand small {
            font-size: 12px;
            color: #cbd5e1;
            display: block;
            margin-top: 5px;
        }

        .section-title {
            font-size: 11px;
            text-transform: uppercase;
            color: #94a3b8;
            margin: 22px 0 8px;
            letter-spacing: 0.8px;
            padding: 0 10px;
        }

        .nav-link {
            color: #e5e7eb;
            padding: 12px 14px;
            margin-bottom: 4px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .nav-link:hover {
            background: #334155;
            color: #ffffff;
            transform: translateX(5px);
        }

        .nav-link.active {
            background: #3b82f6;
            color: #ffffff;
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 16px;
        }

        /* ================= CONTENT ================= */
        .content {
            margin-left: 260px;
            min-height: 100vh;
            transition: margin-left 0.3s ease;
        }

        /* ================= TOPBAR ================= */
        .topbar {
            background: #ffffff;
            padding: 16px 25px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .page-title h4 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }

        .page-title small {
            font-size: 13px;
            color: #64748b;
        }

        /* ================= USER DROPDOWN ================= */
        .user-dropdown .btn {
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 8px;
            color: #475569;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .user-dropdown .btn:hover {
            background: #e2e8f0;
            border-color: #cbd5e1;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
        }

        .dropdown-menu {
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            padding: 8px;
            margin-top: 10px;
        }

        .dropdown-item {
            padding: 10px 16px;
            border-radius: 6px;
            font-size: 14px;
            color: #475569;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: #f1f5f9;
            color: #1e293b;
        }

        .dropdown-item.text-danger:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .dropdown-divider {
            margin: 8px 0;
            border-color: #e2e8f0;
        }

        /* ================= PAGE CONTENT ================= */
        .page-content {
            padding: 25px;
        }

        /* ================= CONTENT CARD ================= */
        .content-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
            margin-bottom: 20px;
        }

        /* ================= STAT CARD ================= */
        .stat-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        /* ================= MOBILE RESPONSIVE ================= */
        @media (max-width: 768px) {
            .sidebar {
                left: -260px;
                transition: left 0.3s ease;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .content {
                margin-left: 0;
            }
            
            .mobile-toggle {
                display: block !important;
            }
        }

        .mobile-toggle {
            display: none;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            width: 44px;
            height: 44px;
            align-items: center;
            justify-content: center;
            color: #475569;
            font-size: 1.2rem;
            transition: all 0.2s ease;
        }

        .mobile-toggle:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        /* ================= SCROLLBAR STYLING ================= */
        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 3px;
        }

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }
    </style>
</head>
<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar" id="sidebar">
    <div class="brand">
        Expense Management<br>
        <small>Employee Panel</small>
    </div>

    <!-- Dashboard -->
    <a href="{{ route('employee.dashboard') }}"
       class="nav-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-gauge"></i> Dashboard
    </a>

    <!-- Expense Management -->
    <div class="section-title">Expense Management</div>
    
    <a href="{{ route('employee.expenses.create') }}" 
       class="nav-link {{ request()->routeIs('employee.expenses.create') ? 'active' : '' }}">
        <i class="fa-solid fa-plus-circle"></i> Add Expense
    </a>
    
    <a href="{{ route('employee.expenses.index') }}" 
       class="nav-link {{ request()->routeIs('employee.expenses.index') ? 'active' : '' }}">
        <i class="fa-solid fa-list-check"></i> My Expenses
    </a>
    <!-- Reports -->
    <div class="section-title">Reports & Analytics</div>
    <li class="nav-item">
    <a class="nav-link" href="{{ route('employee.reports.index') }}">
        <i class="fa-solid fa-chart-bar me-2"></i>
        <span>Reports & Analytics</span>
    </a>
</li>
    <a href="{{ route('employee.reports.index') }}" class="nav-link">
       <i class="bi bi-calendar-month"></i>Monthly Report
    </a>
    
    <a href="{{ route('employee.reports.index') }}" class="nav-link">
        <i class="fa-solid fa-chart-pie"></i> Category-wise Report
    </a>
    
    <a href="#" class="nav-link">
        <i class="fa-solid fa-file-pdf"></i> Export PDF / Excel
    </a>

</div>
<!-- ================= CONTENT ================= -->
<div class="content">
    <!-- ================= TOPBAR ================= -->
    <div class="topbar">
        <button class="mobile-toggle" id="menuToggle">
            <i class="fa-solid fa-bars"></i>
        </button>

        <div class="page-title">
            <h4>@yield('page-title', 'Dashboard')</h4>
            <small>@yield('page-subtitle', 'Employee Expense Management System')</small>
        </div>

        <div class="d-flex align-items-center gap-3">
            @auth
            @php
                $user = auth()->user();
                // Get avatar URL with fallback
                $avatarUrl = $user->avatar 
                    ? (Storage::exists('public/' . $user->avatar) 
                        ? asset('storage/' . $user->avatar) 
                        : '#')
                    : '#';
                $avatarInitial = strtoupper(substr($user->name, 0, 1));
                $hasAvatar = $user->avatar && Storage::exists('public/' . $user->avatar);
            @endphp
            
            <div class="dropdown user-dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center gap-2"
                        data-bs-toggle="dropdown">
                    <div class="avatar-container position-relative">
                        @if($hasAvatar)
                            <img src="{{ $avatarUrl }}" 
                                 class="user-avatar-img rounded-circle" 
                                 alt="{{ $user->name }}"
                                 onerror="handleAvatarError(this, '{{ $avatarInitial }}')">
                        @else
                            <div class="user-avatar rounded-circle d-flex align-items-center justify-content-center">
                                {{ $avatarInitial }}
                            </div>
                        @endif
                    </div>
                    
                    <span class="d-none d-md-inline fw-semibold">
                        {{ $user->name }}
                    </span>
                    <i class="fa-solid fa-chevron-down small ms-1"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow p-3" style="min-width: 220px;">
                    <!-- User Info -->
                    <li class="dropdown-header mb-2">
                        <div class="d-flex align-items-center">
                            <div class="avatar-container me-2">
                                @if($hasAvatar)
                                    <img src="{{ $avatarUrl }}" 
                                         class="dropdown-avatar rounded-circle" 
                                         width="40" 
                                         height="40"
                                         alt="{{ $user->name }}"
                                         onerror="handleDropdownAvatarError(this, '{{ $avatarInitial }}')">
                                @else
                                    <div class="dropdown-avatar-initial rounded-circle d-flex align-items-center justify-content-center">
                                        {{ $avatarInitial }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $user->name }}</h6>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                    </li>
                    
                    <li><hr class="dropdown-divider my-2"></li>
                    
                    <!-- My Profile -->
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('employee.profile.*') ? 'active' : '' }}" 
                           href="{{ route('employee.profile.edit') }}">
                            <i class="fa-solid fa-user me-2 text-primary"></i> My Profile
                        </a>
                    </li>
                    
                    <!-- Change Password -->
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('employee.password.*') ? 'active' : '' }}" 
                           href="{{ route('employee.password.edit') }}">
                            <i class="fa-solid fa-lock me-2 text-warning"></i> Change Password
                        </a>
                    </li>
                    
                    <!-- Reports -->
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('employee.reports.*') ? 'active' : '' }}" 
                           href="{{ route('employee.reports.index') }}">
                            <i class="fa-solid fa-chart-bar me-2 text-info"></i> Reports
                        </a>
                    </li>
                    
                    <li><hr class="dropdown-divider my-2"></li>
                    
                    <!-- Logout -->
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="mb-0">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger w-100 text-start">
                                <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
            @endauth
        </div>
    </div>

    <!-- ================= PAGE CONTENT ================= -->
    <div class="page-content">
        @yield('content')
    </div>
</div>

<style>
/* Avatar Styles */
.avatar-container {
    position: relative;
    display: inline-block;
}

.user-avatar-img {
    width: 36px;
    height: 36px;
    object-fit: cover;
    border: 2px solid #e5e7eb;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.user-avatar {
    width: 36px;
    height: 36px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    font-weight: 600;
    font-size: 14px;
    border: 2px solid #e5e7eb;
}

.dropdown-avatar {
    width: 40px;
    height: 40px;
    object-fit: cover;
    border: 2px solid #e5e7eb;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
}

.dropdown-avatar-initial {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #3b82f6, #1d4ed8);
    color: white;
    font-weight: 600;
    font-size: 16px;
    border: 2px solid #e5e7eb;
}

/* Ensure all avatars are circular */
.rounded-circle {
    border-radius: 50% !important;
}

/* Dropdown Styles */
.dropdown-menu {
    border: 1px solid #e2e8f0;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
}

.dropdown-item {
    padding: 10px 16px;
    border-radius: 6px;
    font-size: 14px;
    color: #475569;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background: #f1f5f9;
    color: #1e293b;
}

.dropdown-item.active {
    background: #eff6ff;
    color: #1d4ed8;
}

.dropdown-item i {
    width: 20px;
    text-align: center;
}

.dropdown-divider {
    margin: 8px 0;
    border-color: #e2e8f0;
}

.dropdown-header {
    padding: 8px 12px;
}
</style>

<script>
// Handle avatar image errors
function handleAvatarError(img, initial) {
    console.log('Avatar image failed to load, showing initial:', initial);
    
    // Hide the broken image
    img.style.display = 'none';
    
    // Create and show fallback
    const parent = img.parentElement;
    const fallback = document.createElement('div');
    fallback.className = 'user-avatar rounded-circle d-flex align-items-center justify-content-center';
    fallback.textContent = initial;
    fallback.style.width = '36px';
    fallback.style.height = '36px';
    fallback.style.fontSize = '14px';
    fallback.style.fontWeight = '600';
    fallback.style.background = 'linear-gradient(135deg, #3b82f6, #1d4ed8)';
    fallback.style.color = 'white';
    fallback.style.border = '2px solid #e5e7eb';
    
    parent.appendChild(fallback);
    
    // Prevent infinite error loop
    img.onerror = null;
}

function handleDropdownAvatarError(img, initial) {
    console.log('Dropdown avatar image failed to load, showing initial:', initial);
    
    // Hide the broken image
    img.style.display = 'none';
    
    // Create and show fallback
    const parent = img.parentElement;
    const fallback = document.createElement('div');
    fallback.className = 'dropdown-avatar-initial rounded-circle d-flex align-items-center justify-content-center';
    fallback.textContent = initial;
    fallback.style.width = '40px';
    fallback.style.height = '40px';
    fallback.style.fontSize = '16px';
    fallback.style.fontWeight = '600';
    fallback.style.background = 'linear-gradient(135deg, #3b82f6, #1d4ed8)';
    fallback.style.color = 'white';
    fallback.style.border = '2px solid #e5e7eb';
    
    parent.appendChild(fallback);
    
    // Prevent infinite error loop
    img.onerror = null;
}

// Check images on page load
document.addEventListener('DOMContentLoaded', function() {
    const avatarImages = document.querySelectorAll('.user-avatar-img, .dropdown-avatar');
    
    avatarImages.forEach(img => {
        // If image is already loaded and failed
        if (img.complete && img.naturalHeight === 0) {
            const initial = img.alt ? img.alt.charAt(0).toUpperCase() : 'U';
            if (img.classList.contains('user-avatar-img')) {
                handleAvatarError(img, initial);
            } else {
                handleDropdownAvatarError(img, initial);
            }
        }
        
        // Add error event listeners
        img.addEventListener('error', function() {
            const initial = this.alt ? this.alt.charAt(0).toUpperCase() : 'U';
            if (this.classList.contains('user-avatar-img')) {
                handleAvatarError(this, initial);
            } else {
                handleDropdownAvatarError(this, initial);
            }
        });
    });
});
</script>
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Mobile sidebar toggle
    document.getElementById('menuToggle')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('active');
    });

    // Close sidebar when clicking outside on mobile
    document.addEventListener('click', (event) => {
        const sidebar = document.getElementById('sidebar');
        const menuToggle = document.getElementById('menuToggle');
        
        if (window.innerWidth <= 768 && 
            !sidebar.contains(event.target) && 
            !menuToggle.contains(event.target) && 
            sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    });

    // Close sidebar on window resize
    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            document.getElementById('sidebar').classList.remove('active');
        }
    });
</script>

@stack('scripts')
</body>
</html>