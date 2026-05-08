<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru - @yield('title', 'Sistem Manajemen Sekolah')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f1f5f9;
            overflow: hidden;
        }

        /* Scrollbar styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #e2e8f0;
        }

        ::-webkit-scrollbar-thumb {
            background: #94a3b8;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        /* Sidebar Styles */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            z-index: 100;
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-header h2 i {
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.15);
            padding: 8px;
            border-radius: 12px;
        }

        .sidebar-header p {
            font-size: 0.75rem;
            color: #94a3b8;
            margin-top: 8px;
            margin-bottom: 0;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 15px;
            flex: 1;
            margin: 0;
        }

        .sidebar-menu-item {
            margin: 5px 0;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .sidebar-menu-item a {
            color: #cbd5e1;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar-menu-item a i {
            width: 24px;
            font-size: 1.1rem;
            text-align: center;
        }

        .sidebar-menu-item:hover {
            background: rgba(255, 255, 255, 0.08);
        }

        .sidebar-menu-item:hover a {
            color: white;
            transform: translateX(5px);
        }

        .sidebar-menu-item.active {
            background: linear-gradient(90deg, rgba(59, 130, 246, 0.2) 0%, transparent 100%);
        }

        .sidebar-menu-item.active a {
            color: white;
            font-weight: 600;
        }

        /* Logout Menu Item - Di bawah Data Absensi */
        .sidebar-menu-item.logout-item {
            margin-top: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 10px;
        }

        .sidebar-menu-item.logout-item .logout-btn {
            color: #cbd5e1;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            cursor: pointer;
            width: 100%;
            background: none;
            border: none;
        }

        .sidebar-menu-item.logout-item .logout-btn i {
            width: 24px;
            font-size: 1.1rem;
        }

        .sidebar-menu-item.logout-item:hover {
            background: rgba(220, 53, 69, 0.2);
        }

        .sidebar-menu-item.logout-item:hover .logout-btn {
            color: #f8d7da;
            transform: translateX(5px);
        }

        /* Content area */
        .content-area {
            flex: 1;
            overflow-y: auto;
            background: #f1f5f9;
            display: flex;
            flex-direction: column;
        }

        /* Navbar Styles */
        .navbar-custom {
            background: white;
            padding: 12px 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .page-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #1e293b;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar i {
            font-size: 20px;
            color: white;
        }

        .user-details {
            text-align: right;
        }

        .user-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 0.9rem;
        }

        .user-role {
            font-size: 0.7rem;
            color: #64748b;
        }

        /* Main Content */
        .main-content {
            padding: 25px;
            flex: 1;
        }

        /* Footer */
        .footer-copyright {
            background: white;
            padding: 12px 25px;
            text-align: center;
            border-top: 1px solid #e2e8f0;
            margin-top: auto;
        }

        .footer-copyright p {
            margin: 0;
            color: #64748b;
            font-size: 0.75rem;
        }

        .footer-copyright a {
            color: #667eea;
            text-decoration: none;
        }

        .footer-copyright a:hover {
            text-decoration: underline;
        }

        /* Card styling */
        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        /* Table styling */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }

        .data-table th {
            background: #f8fafc;
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: #1e293b;
            border-bottom: 2px solid #e2e8f0;
        }

        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .data-table tr:hover {
            background: #f8fafc;
        }

        /* Button styling */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
        }

        .btn-warning {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
        }

        .btn-info {
            background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%);
            color: white;
        }

        .btn-info:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 250px;
                position: fixed;
                left: -250px;
                height: 100vh;
                z-index: 1000;
                transition: left 0.3s ease;
            }
            
            .sidebar.active {
                left: 0;
            }
            
            .sidebar h2 {
                font-size: 1.2rem;
            }
            
            .navbar-custom {
                padding: 10px 15px;
            }
            
            .user-details {
                display: none;
            }
            
            .btn {
                padding: 6px 12px;
                font-size: 0.75rem;
            }
            
            .data-table th,
            .data-table td {
                padding: 8px 12px;
                font-size: 0.75rem;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .menu-toggle {
                display: block !important;
            }
            
            .footer-copyright {
                padding: 10px 15px;
            }
            
            .footer-copyright p {
                font-size: 0.65rem;
            }
        }
        
        @media (min-width: 769px) {
            .menu-toggle {
                display: none;
            }
        }
        
        .menu-toggle {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #1e293b;
            cursor: pointer;
            padding: 8px;
        }
    </style>
</head>
<body>

<div style="display: flex; height: 100vh;">
    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2>
                <i class="fas fa-chalkboard-user"></i>
                Guru Panel
            </h2>
            <p>Selamat datang, {{ Auth::user()->name ?? 'Guru' }}</p>
        </div>

        <ul class="sidebar-menu">
            <li class="sidebar-menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <a href="{{ route('guru.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="sidebar-menu-item {{ request()->routeIs('guru.nilai.*') ? 'active' : '' }}">
                <a href="{{ route('guru.nilai.index') }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Data Nilai</span>
                </a>
            </li>
            <li class="sidebar-menu-item {{ request()->routeIs('guru.absensi.*') ? 'active' : '' }}">
                <a href="{{ route('guru.absensi.index') }}">
                    <i class="fas fa-calendar-alt"></i>
                    <span>Data Absensi</span>
                </a>
            </li>
            
            <!-- Tombol Logout di bawah Data Absensi -->
            <li class="sidebar-menu-item logout-item">
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
                <button class="logout-btn" onclick="event.preventDefault(); confirmLogout();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </li>
        </ul>
    </div>

    <!-- CONTENT AREA -->
    <div class="content-area">
        <!-- Navbar -->
        <div class="navbar-custom">
            <div>
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <span class="page-title">@yield('title', 'Dashboard')</span>
            </div>
            <div class="user-info">
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name ?? 'Guru' }}</div>
                    <div class="user-role">Guru BK</div>
                </div>
                <div class="user-avatar">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>

        <!-- Footer Copyright -->
        <div class="footer-copyright">
            <p>&copy; {{ date('Y') }} <strong>BK SCHOOL</strong>. All rights reserved.</p>
            <p class="mt-1" style="font-size: 0.7rem;">Sistem Informasi Bimbingan Konseling | Membangun Karakter Unggul</p>
        </div>
    </div>
</div>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Sidebar toggle untuk mobile
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
    
    // Close sidebar saat klik di luar (mobile)
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
    
    // Logout confirmation
    function confirmLogout() {
        Swal.fire({
            title: 'Yakin ingin logout?',
            text: 'Anda akan keluar dari sistem!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: '<i class="fas fa-sign-out-alt me-2"></i>Ya, Logout!',
            cancelButtonText: '<i class="fas fa-times me-2"></i>Batal',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Logout...',
                    text: 'Sedang mengakhiri sesi',
                    icon: 'info',
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                setTimeout(() => {
                    document.getElementById('logout-form').submit();
                }, 500);
            }
        });
    }
    
    // Active menu highlight berdasarkan URL
    const currentUrl = window.location.href;
    const menuItems = document.querySelectorAll('.sidebar-menu-item a');
    
    menuItems.forEach(item => {
        if (currentUrl.includes(item.getAttribute('href'))) {
            item.closest('.sidebar-menu-item').classList.add('active');
        }
    });
</script>

@stack('scripts')

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>