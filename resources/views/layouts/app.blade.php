<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Jobs In</title>
    
    <!-- Bootstrap 5.3.2 CSS dari CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Custom Styles -->
    <style>
        /* Theme Colors */
        :root {
            --primary: #0d6efd;
            --secondary: #6c757d;
            --success: #198754;
            --warning: #ffc107;
            --danger: #dc3545;
            --info: #0dcaf0;
            --light: #f8f9fa;
            --dark: #212529;
        }
        
        /* General Styles */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        /* Navbar Customization */
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }
        
        .navbar-brand i {
            margin-right: 8px;
        }
        
        /* Job Cards */
        .job-card {
            transition: all 0.3s ease;
            border: 1px solid #dee2e6;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .job-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            border-color: var(--primary);
        }
        
        .job-card-header {
            background: linear-gradient(135deg, var(--primary), #0b5ed7);
            color: white;
            padding: 15px 20px;
        }
        
        /* Stats Cards */
        .stat-card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            font-size: 2.5rem;
            opacity: 0.8;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 0;
            border-radius: 15px;
            margin-bottom: 40px;
        }
        
        /* Footer */
        .footer {
            background-color: var(--dark);
            color: white;
            padding: 30px 0;
            margin-top: 50px;
        }
        
        /* Badges */
        .badge-job-type {
            font-size: 0.75em;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }
        
        /* Sidebar for Admin/HRD */
        .sidebar {
            background: linear-gradient(to bottom, #ffffff, #f8f9fa);
            min-height: calc(100vh - 70px);
            border-right: 1px solid #dee2e6;
            padding: 20px 0;
        }
        
        .sidebar-sticky {
            position: sticky;
            top: 20px;
        }
        
        .sidebar .nav-link {
            color: var(--dark);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.2s;
        }
        
        .sidebar .nav-link:hover {
            background-color: rgba(13, 110, 253, 0.1);
            color: var(--primary);
        }
        
        .sidebar .nav-link.active {
            background-color: var(--primary);
            color: white;
            font-weight: 500;
        }
        
        /* Tables */
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }
        
        /* Buttons */
        .btn-rounded {
            border-radius: 25px;
            padding: 8px 20px;
        }
        
        /* Alert Customization */
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        /* Custom Utility Classes */
        .shadow-soft {
            box-shadow: 0 4px 12px rgba(0,0,0,0.08) !important;
        }
        
        .shadow-medium {
            box-shadow: 0 6px 18px rgba(0,0,0,0.12) !important;
        }
        
        .shadow-strong {
            box-shadow: 0 8px 24px rgba(0,0,0,0.16) !important;
        }
        
        /* ============================================ */
        /* PAGINATION FIX - HIDE ICONS ONLY IN PAGINATION */
        /* ============================================ */
        
        /* 1. Hanya hide SVG di dalam .pagination */
        .pagination svg {
            display: none !important;
            width: 0 !important;
            height: 0 !important;
            visibility: hidden !important;
        }
        
        /* 2. Hanya hide .bi icon di dalam .pagination */
        .pagination .bi {
            display: none !important;
        }
        
        /* 3. Style untuk pagination link */
        .pagination .page-link {
            padding: 0.375rem 0.75rem !important;
            font-size: 0.875rem !important;
            border: 1px solid #dee2e6 !important;
            background-color: white !important;
            color: #0d6efd !important;
            text-decoration: none !important;
            border-radius: 0.375rem !important;
            line-height: 1.2 !important;
            min-width: auto !important;
        }
        
        /* 4. Active state */
        .pagination .page-item.active .page-link {
            background-color: #0d6efd !important;
            border-color: #0d6efd !important;
            color: white !important;
        }
        
        /* 5. Disabled state */
        .pagination .page-item.disabled .page-link {
            color: #6c757d !important;
            background-color: #f8f9fa !important;
            cursor: not-allowed;
        }
        
        /* 6. Hover state */
        .pagination .page-item:not(.disabled):not(.active) .page-link:hover {
            background-color: #f8f9fa !important;
            border-color: #0d6efd !important;
        }
        
        /* 7. CUSTOM SIMPLE PAGINATION (Alternative) */
        .simple-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            margin-top: 1rem;
            border-top: 1px solid #dee2e6;
        }
        
        .simple-pagination-info {
            color: #6c757d;
            font-size: 0.875rem;
        }
        
        .simple-pagination-links {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }
        
        .simple-pagination-btn {
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid #dee2e6;
            border-radius: 0.375rem;
            text-decoration: none;
            background: white;
            color: #0d6efd;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 80px;
        }
        
        .simple-pagination-btn:hover {
            background-color: #f8f9fa;
            border-color: #0d6efd;
        }
        
        .simple-pagination-btn.disabled {
            color: #6c757d;
            background-color: #f8f9fa;
            cursor: not-allowed;
        }
        
        /* 8. Pagination dalam card */
        .card .pagination {
            justify-content: center;
            margin-top: 1.5rem;
        }
        
        /* 9. Responsive */
        @media (max-width: 768px) {
            .hero-section {
                padding: 40px 0;
            }
            
            .display-4 {
                font-size: 2rem;
            }
            
            .simple-pagination {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
            
            .simple-pagination-links {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">
                <i class="bi bi-briefcase-fill"></i> Jobs In
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}">
                            <i class="bi bi-house"></i> Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('jobs.index') }}">
                            <i class="bi bi-search"></i> Cari Lowongan
                        </a>
                    </li>
                    @auth
                        <!-- Tampilkan menu HRD hanya untuk HRD -->
                        @if(auth()->user()->isHRD())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('hrd.dashboard') }}">
                                    <i class="bi bi-speedometer2"></i> Dashboard HRD
                                </a>
                            </li>
                        @endif
                        
                        <!-- Tampilkan menu Admin hanya untuk Admin -->
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.dashboard') }}">
                                    <i class="bi bi-shield-check"></i> Admin Panel
                                </a>
                            </li>
                        @endif
                        
                        <!-- Tampilkan menu Applicant hanya untuk Applicant -->
                        @if(auth()->user()->isApplicant())
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('jobs.my-applications') }}">
                                    <i class="bi bi-file-text"></i> Lamaran Saya
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>
                
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ auth()->user()->name }}
                                @if(auth()->user()->isHRD())
                                    <span class="badge bg-primary ms-1">HRD</span>
                                @elseif(auth()->user()->isAdmin())
                                    <span class="badge bg-danger ms-1">Admin</span>
                                @else
                                    <span class="badge bg-success ms-1">applicant</span>
                                @endif
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <!-- PERBAIKAN: Ganti href="#" dengan route('profile') -->
                                    <a class="dropdown-item" href="{{ route('profile') }}">
                                        <i class="bi bi-person me-2"></i> Profil Saya
                                    </a>
                                </li>
                                @if(auth()->user()->isApplicant())
                                    <li>
                                        <a class="dropdown-item" href="{{ route('jobs.my-applications') }}">
                                            <i class="bi bi-file-text me-2"></i> Lamaran Saya
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                        @csrf
                                        <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                                        </a>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-rounded ms-2" href="{{ route('register') }}">
                                <i class="bi bi-person-plus"></i> Daftar
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-4">
        <div class="container">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-soft" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show shadow-soft" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show shadow-soft" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show shadow-soft" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> 
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            
            <!-- Page Content -->
            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">
                        <i class="bi bi-briefcase-fill me-2"></i> Jobs In
                    </h5>
                    <p class="text-light">Platform pencarian kerja terpercaya yang menghubungkan perusahaan dengan talenta terbaik.</p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Tautan Cepat</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('jobs.index') }}" class="text-light text-decoration-none">Cari Lowongan</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}" class="text-light text-decoration-none">Daftar sebagai Pencari Kerja</a></li>
                        <li class="mb-2"><a href="{{ route('register') }}?role=hrd" class="text-light text-decoration-none">Daftar sebagai Perusahaan</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="mb-3">Kontak</h5>
                    <ul class="list-unstyled text-light">
                        <li class="mb-2"><i class="bi bi-envelope me-2"></i> info@jobsIn.com</li>
                        <li class="mb-2"><i class="bi bi-telephone me-2"></i> (+62) 896-7673-7200</li>
                        <li><i class="bi bi-geo-alt me-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <hr class="bg-light">
            <div class="text-center pt-3">
                <p class="mb-0 text-light">&copy; {{ date('Y') }} Jobs In. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    
    <!-- Additional Scripts -->
    <script>
        // ============================================
        // PAGINATION FIX - HIDE ICONS ONLY IN PAGINATION
        // ============================================
        function fixPaginationIconsOnly() {
            // Hanya target pagination
            document.querySelectorAll('.pagination').forEach(pagination => {
                // Remove SVG in pagination only
                pagination.querySelectorAll('svg').forEach(svg => {
                    svg.remove();
                });
                
                // Remove .bi icons in pagination only
                pagination.querySelectorAll('.bi').forEach(icon => {
                    icon.remove();
                });
                
                // Replace arrow symbols with text in pagination
                pagination.querySelectorAll('.page-link').forEach(link => {
                    let html = link.innerHTML;
                    
                    // Remove any HTML tags
                    let cleanText = html.replace(/<[^>]*>/g, '').trim();
                    
                    // Replace symbols and English text with Indonesian
                    if (cleanText === '‹' || cleanText === '«' || 
                        cleanText.includes('Previous') || 
                        link.getAttribute('rel') === 'prev' ||
                        link.getAttribute('aria-label') === 'Previous') {
                        link.innerHTML = 'Sebelumnya';
                    } else if (cleanText === '›' || cleanText === '»' || 
                              cleanText.includes('Next') || 
                              link.getAttribute('rel') === 'next' ||
                              link.getAttribute('aria-label') === 'Next') {
                        link.innerHTML = 'Selanjutnya';
                    }
                    
                    // Remove any hidden spans in pagination
                    link.querySelectorAll('.visually-hidden, .sr-only, [aria-hidden="true"]').forEach(el => {
                        el.remove();
                    });
                });
            });
        }

        // Run on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Fix pagination icons only
            fixPaginationIconsOnly();
            
            // Fix again after a delay (for dynamic content)
            setTimeout(fixPaginationIconsOnly, 100);
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                var alerts = document.querySelectorAll('.alert');
                alerts.forEach(function(alert) {
                    var bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
        });

        // Confirm before delete
        function confirmDelete(event, message = 'Apakah Anda yakin ingin menghapus?') {
            if (!confirm(message)) {
                event.preventDefault();
                return false;
            }
            return true;
        }
    </script>
    
    @yield('scripts')
</body>
</html>