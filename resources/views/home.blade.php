@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero-section bg-primary bg-gradient text-white py-5 mb-5 rounded">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold">Temukan Pekerjaan Impianmu</h1>
                <p class="lead">Bergabunglah dengan ribuan perusahaan terkemuka dan mulai karirmu di sini.</p>
                <a href="{{ route('jobs.index') }}" class="btn btn-light btn-lg">Cari Lowongan</a>
            </div>
            <div class="col-lg-4">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&q=80&w=1200" alt="Job Illustration" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-primary">
                <div class="card-body text-center">
                    <i class="bi bi-briefcase display-4 text-primary mb-3"></i>
                    <h3>{{ $totalJobs ?? '1000+' }}</h3>
                    <p class="text-muted">Lowongan Tersedia</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-success">
                <div class="card-body text-center">
                    <i class="bi bi-building display-4 text-success mb-3"></i>
                    <h3>{{ $totalCompanies ?? '500+' }}</h3>
                    <p class="text-muted">Perusahaan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card stat-card border-warning">
                <div class="card-body text-center">
                    <i class="bi bi-people display-4 text-warning mb-3"></i>
                    <h3>{{ $totalApplicants ?? '10,000+' }}</h3>
                    <p class="text-muted">Pencari Kerja</p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="mb-4">Lowongan Terbaru</h2>
    
    <div class="row">
        @foreach($jobs as $job)
        <div class="col-md-6 col-lg-4 mb-4">
            <div class="card job-card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h5 class="card-title mb-1">{{ $job->title }}</h5>
                            <p class="text-muted mb-0">{{ $job->user->company_name ?? $job->user->name }}</p>
                        </div>
                        <span class="badge bg-primary badge-job-type">{{ $job->type_label }}</span>
                    </div>
                    
                    <p class="card-text text-truncate">{{ Str::limit($job->description, 100) }}</p>
                    
                    <div class="mb-3">
                        <i class="bi bi-geo-alt"></i> {{ $job->location }}
                        <br>
                        <i class="bi bi-currency-dollar"></i> 
                        @if($job->salary_min && $job->salary_max)
                            Rp {{ number_format($job->salary_min, 0, ',', '.') }} - Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                        @else
                            Gaji Negosiasi
                        @endif
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center">
                        <small class="text-muted">
                            <i class="bi bi-clock"></i> {{ $job->deadline->diffForHumans() }}
                        </small>
                        <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-sm btn-outline-primary">Lihat Detail</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="text-center mt-4">
        <a href="{{ route('jobs.index') }}" class="btn btn-primary">Lihat Semua Lowongan</a>
    </div>

    <div class="row mt-5">
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Untuk Pencari Kerja</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Daftar gratis</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Upload CV mudah</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-success"></i> Lamar dengan satu klik</li>
                        <li><i class="bi bi-check-circle-fill text-success"></i> Pantau status lamaran</li>
                    </ul>
                    <a href="{{ route('register') }}?role=applicant" class="btn btn-success">Daftar sebagai Pencari Kerja</a>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">Untuk Perusahaan/HRD</h4>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary"></i> Pasang lowongan gratis</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary"></i> Kelola pelamar</li>
                        <li class="mb-2"><i class="bi bi-check-circle-fill text-primary"></i> Filter CV otomatis</li>
                        <li><i class="bi bi-check-circle-fill text-primary"></i> Dashboard lengkap</li>
                    </ul>
                    <a href="{{ route('register') }}?role=hrd" class="btn btn-primary">Daftar sebagai HRD</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection