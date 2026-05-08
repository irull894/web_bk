<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Panel - BK SCHOOL</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }
        
        /* Sidebar Styles */
        #sidebar {
            min-width: 280px;
            max-width: 280px;
            background: linear-gradient(180deg, #2c3e66 0%, #1a2a4f 100%);
            color: #ecf0f1;
            transition: all 0.3s ease;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
        }
        
        #sidebar .sidebar-header {
            padding: 25px 20px;
            background: rgba(0, 0, 0, 0.15);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        #sidebar .sidebar-header h3 {
            font-size: 1.5rem;
            font-weight: 700;
            margin: 0;
            letter-spacing: 1px;
        }
        
        #sidebar .sidebar-header h3 i {
            font-size: 1.8rem;
            background: rgba(255, 255, 255, 0.2);
            padding: 8px;
            border-radius: 12px;
            margin-right: 10px;
        }
        
        #sidebar ul.components {
            padding: 20px 0;
        }
        
        #sidebar ul li {
            margin: 5px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
        }
        
        #sidebar ul li a {
            padding: 12px 18px;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.75);
            text-decoration: none;
            font-weight: 500;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
        }
        
        #sidebar ul li a i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 12px;
            text-align: center;
        }
        
        #sidebar ul li a:hover {
            color: #fff;
            background: rgba(255, 255, 255, 0.15);
            transform: translateX(5px);
        }
        
        #sidebar ul li.active {
            background: rgba(255, 255, 255, 0.12);
        }
        
        #sidebar ul li.active > a {
            color: #fff;
            font-weight: 600;
            background: linear-gradient(90deg, rgba(78, 115, 223, 0.3) 0%, transparent 100%);
        }
        
        /* Logout Button */
        #sidebar ul li:last-child {
            margin-top: auto;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 15px;
        }
        
        #sidebar .logout-btn {
            width: 100%;
            text-align: left;
            padding: 12px 18px;
            color: rgba(255, 255, 255, 0.75);
            background: transparent;
            border: none;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
        }
        
        #sidebar .logout-btn i {
            width: 24px;
            margin-right: 12px;
        }
        
        #sidebar .logout-btn:hover {
            background: rgba(220, 53, 69, 0.2);
            color: #f8d7da;
            transform: translateX(5px);
        }
        
        /* Content Area */
        #content {
            width: 100%;
            padding: 0;
            background: #f8f9fc;
            overflow-x: hidden;
        }
        
        /* Navbar Styles */
        .navbar-custom {
            padding: 12px 25px;
            background: white;
            border: none;
            border-radius: 0;
            margin-bottom: 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        
        .navbar-custom .navbar-brand {
            font-weight: 700;
            color: #4e73df;
        }
        
        .profile-dropdown {
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 40px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .profile-dropdown:hover {
            background: #f8f9fc;
        }
        
        .profile-name {
            font-weight: 500;
            color: #4a5568;
            font-size: 0.9rem;
        }
        
        .profile-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #4e73df;
        }
        
        /* Sidebar Toggle Button */
        .sidebar-toggle {
            background: #4e73df;
            border: none;
            color: white;
            padding: 8px 12px;
            border-radius: 10px;
            transition: all 0.3s ease;
        }
        
        .sidebar-toggle:hover {
            background: #224abe;
            transform: scale(1.05);
        }
        
        /* Main Content Area */
        .main-content {
            padding: 25px;
            min-height: calc(100vh - 70px);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
                position: fixed;
                height: 100vh;
                z-index: 1000;
            }
            
            #sidebar.active {
                margin-left: 0;
            }
            
            #sidebarCollapse {
                display: block !important;
            }
            
            .navbar-custom {
                padding: 10px 15px;
            }
            
            .profile-name {
                display: none;
            }
            
            .main-content {
                padding: 15px;
            }
        }
        
        @media (min-width: 769px) {
            #sidebarCollapse {
                display: none !important;
            }
        }
        
        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #4e73df;
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #224abe;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .main-content {
            animation: fadeIn 0.4s ease-out;
        }
    </style>
</head>
<body>

<div id="wrapper">
    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header text-center">
            <h3>
                <i class="fas fa-hand-holding-heart me-2"></i>
                BK SCHOOL
            </h3>
            <small class="d-block mt-2 opacity-50">Bimbingan Konseling</small>
        </div>

        <ul class="list-unstyled components">
            <li class="{{ request()->is('admin*') && !request()->is('admin/siswa') && !request()->is('admin/user') ? 'active' : '' }}">
                <a href="/admin">
                    <i class="fas fa-fw fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="{{ request()->is('admin/siswa*') ? 'active' : '' }}">
                <a href="{{ route('admin.siswa') }}">
                    <i class="fas fa-fw fa-user-graduate"></i> Data Siswa
                </a>
            </li>
            <li class="{{ request()->is('admin/user*') ? 'active' : '' }}">
                <a href="{{ route('admin.user') }}">
                    <i class="fas fa-fw fa-users"></i> Data User
                </a>
            </li>
            <li>
                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                    @csrf
                    <button type="submit" class="logout-btn" onclick="event.preventDefault(); confirmLogout();">
                        <i class="fas fa-fw fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Content -->
    <div id="content">
        <!-- Navbar -->
        <nav class="navbar navbar-custom">
            <div class="container-fluid">
                <button type="button" id="sidebarCollapse" class="btn sidebar-toggle d-md-none">
                    <i class="fas fa-align-left"></i>
                </button>
                
                <div class="ms-auto">
                    <div class="dropdown">
                        <div class="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="profile-name">
                                <i class="fas fa-user-shield me-1"></i>
                                {{ Auth::user()->name ?? 'Administrator' }}
                            </span>
                            <img class="profile-avatar" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'Admin') }}&background=4e73df&color=fff&bold=true" alt="Avatar">
                            <i class="fas fa-chevron-down ms-1" style="font-size: 12px; color: #a0aec0;"></i>
                        </div>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2" style="border-radius: 12px;">
                            <li><h6 class="dropdown-header">
                                <i class="fas fa-user-circle me-2"></i> {{ Auth::user()->name ?? 'Admin Panel' }}
                            </h6></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <button class="dropdown-item text-danger" onclick="confirmLogout()">
                                    <i class="fas fa-sign-out-alt me-2"></i> Logout
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // Sidebar Toggle untuk mobile
    document.getElementById('sidebarCollapse')?.addEventListener('click', () => {
        document.getElementById('sidebar').classList.toggle('active');
    });
    
    // Confirm Logout dengan SweetAlert
    function confirmLogout() {
        Swal.fire({
            title: 'Yakin ingin logout?',
            text: 'Anda akan keluar dari sistem Admin Panel',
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
                    allowOutsideClick: false,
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
    
    // Auto close sidebar saat klik di luar (mobile)
    document.addEventListener('click', function(event) {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarCollapse');
        
        if (window.innerWidth <= 768 && sidebar.classList.contains('active')) {
            if (!sidebar.contains(event.target) && !toggleBtn.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
    
    // Set active menu berdasarkan URL
    const currentPath = window.location.pathname;
    document.querySelectorAll('#sidebar ul li').forEach(li => {
        const link = li.querySelector('a');
        if (link && link.getAttribute('href') === currentPath) {
            li.classList.add('active');
        } else if (currentPath === '/admin' && link?.getAttribute('href') === '/admin') {
            li.classList.add('active');
        }
    });
</script>
</body>
</html>