@extends('layouts.app')

@section('title', 'HRD Dashboard')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <div class="sidebar-sticky">
                <div class="text-center py-3">
                    <div class="mb-3">
                        <i class="bi bi-building display-4 text-primary"></i>
                    </div>
                    <h6>{{ auth()->user()->company_name ?? 'Company Name' }}</h6>
                    <small class="text-muted">HRD Dashboard</small>
                </div>
                
                <h5 class="px-3 py-3 border-bottom">HRD Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('hrd.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hrd.jobs') }}">
                            <i class="bi bi-briefcase me-2"></i> Lowongan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hrd.jobs.create') }}">
                            <i class="bi bi-plus-circle me-2"></i> Buat Lowongan Baru
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('hrd.applications') }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Lamaran Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">HRD Dashboard</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="{{ route('hrd.jobs.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i> Buat Lowongan Baru
                    </a>
                </div>
            </div>

            <!-- Welcome Card -->
            <div class="card bg-primary text-white mb-4">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h4 class="card-title">Selamat Datang, {{ auth()->user()->name }}!</h4>
                            <p class="card-text">Kelola lowongan pekerjaan, review lamaran, dan temukan talenta terbaik untuk perusahaan Anda.</p>
                            <a href="{{ route('hrd.jobs.create') }}" class="btn btn-light">Buat Lowongan Pertama</a>
                        </div>
                        <div class="col-md-4 text-center">
                            <i class="bi bi-building display-1 opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="row mb-4">
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-primary shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted fw-normal">Total Lowongan</h6>
                                    <h3 class="fw-bold">{{ $stats['total_jobs'] ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon text-primary">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-success shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted fw-normal">Lowongan Aktif</h6>
                                    <h3 class="fw-bold">{{ $stats['active_jobs'] ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon text-success">
                                    <i class="bi bi-check-circle-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-warning shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted fw-normal">Total Lamaran</h6>
                                    <h3 class="fw-bold">{{ $stats['total_applications'] ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon text-warning">
                                    <i class="bi bi-file-earmark-text-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card stat-card border-info shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div>
                                    <h6 class="text-muted fw-normal">Menunggu Review</h6>
                                    <h3 class="fw-bold">{{ $stats['pending_applications'] ?? 0 }}</h3>
                                </div>
                                <div class="stat-icon text-info">
                                    <i class="bi bi-clock-fill"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="row">
                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Lowongan Terbaru</h6>
                            <a href="{{ route('hrd.jobs') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            @if($recentJobs && $recentJobs->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($recentJobs as $job)
                                    <div class="list-group-item border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $job->title }}</h6>
                                                <small class="text-muted">
                                                    <i class="bi bi-calendar me-1"></i>
                                                    Deadline: {{ $job->deadline->format('d M Y') }}
                                                </small>
                                            </div>
                                            <span class="badge bg-{{ $job->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ $job->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted mb-0">Belum ada lowongan</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 mb-4">
                    <div class="card shadow-sm">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Lamaran Terbaru</h6>
                            <a href="{{ route('hrd.applications') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                        </div>
                        <div class="card-body">
                            @if($recentApplications && $recentApplications->count() > 0)
                                <div class="list-group list-group-flush">
                                    @foreach($recentApplications as $application)
                                    <div class="list-group-item border-0 px-0">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $application->user->name }}</h6>
                                                <small class="text-muted">
                                                    Melamar: {{ Str::limit($application->job->title, 30) }}
                                                </small>
                                            </div>
                                            <span class="badge bg-{{ $application->status == 'pending' ? 'warning' : ($application->status == 'accepted' ? 'success' : 'danger') }}">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted mb-0">Belum ada lamaran</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <h6 class="mb-0">Aksi Cepat</h6>
                        </div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('hrd.jobs.create') }}" class="btn btn-primary w-100 py-3">
                                        <i class="bi bi-plus-circle display-6 d-block mb-2"></i>
                                        Buat Lowongan
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('hrd.jobs') }}" class="btn btn-outline-primary w-100 py-3">
                                        <i class="bi bi-briefcase display-6 d-block mb-2"></i>
                                        Kelola Lowongan
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="{{ route('hrd.applications') }}" class="btn btn-outline-success w-100 py-3">
                                        <i class="bi bi-file-earmark-text display-6 d-block mb-2"></i>
                                        Lihat Lamaran
                                    </a>
                                </div>
                                <div class="col-md-3 col-6">
                                    <a href="#" class="btn btn-outline-info w-100 py-3">
                                        <i class="bi bi-bar-chart display-6 d-block mb-2"></i>
                                        Analytics
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection