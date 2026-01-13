@extends('layouts.app')

@section('title', 'Cari Lowongan Kerja')

@section('content')
<!-- Hero Search -->
<div class="hero-section bg-primary text-white py-5 mb-5 rounded-3">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="display-5 fw-bold mb-3">Temukan Pekerjaan Impianmu</h1>
            <p class="lead mb-4">Cari dari ribuan lowongan kerja terbaru dari perusahaan terpercaya</p>
        </div>
        
        <form action="{{ route('jobs.index') }}" method="GET" class="bg-white p-4 rounded-3 shadow">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="bi bi-search text-primary"></i>
                        </span>
                        <input type="text" name="search" class="form-control border-0" 
                               placeholder="Cari pekerjaan, perusahaan, atau keyword..." 
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0">
                            <i class="bi bi-geo-alt text-primary"></i>
                        </span>
                        <input type="text" name="location" class="form-control border-0" 
                               placeholder="Lokasi" value="{{ request('location') }}" 
                               list="locationSuggestions">
                        <datalist id="locationSuggestions">
                            @foreach($locations ?? [] as $location)
                                <option value="{{ $location }}">
                            @endforeach
                        </datalist>
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="type" class="form-select border-0">
                        <option value="">Semua Tipe Pekerjaan</option>
                        @foreach($jobTypes ?? [] as $key => $label)
                            <option value="{{ $key }}" {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-2"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Filters Sidebar -->
        <div class="col-lg-3 mb-4">
            
            
            <!-- For Employers Card -->
            @guest
            <div class="card shadow-sm border-0 mt-4 bg-success text-white">
                <div class="card-body text-center">
                    <i class="bi bi-building display-4 mb-3"></i>
                    <h5>Untuk Perusahaan</h5>
                    <p class="small">Pasang lowongan gratis dan temukan talenta terbaik</p>
                    <a href="{{ route('register') }}?role=hrd" class="btn btn-light btn-sm">Daftar sebagai HRD</a>
                </div>
            </div>
            @endguest
        </div>

        <!-- Job Listings -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="mb-0">Lowongan Tersedia</h4>
                    <p class="text-muted mb-0">
                        @if($jobs->count() > 0)
                            Menampilkan {{ $jobs->count() }} lowongan
                        @else
                            Tidak ada lowongan ditemukan
                        @endif
                    </p>
                </div>
                
                <!-- Active Filters -->
                @if(request()->anyFilled(['search', 'location', 'type', 'salary_min', 'salary_max', 'location_filter']))
                <div class="d-flex flex-wrap gap-2">
                    @if(request('search'))
                    <span class="badge bg-primary d-flex align-items-center">
                        Pencarian: {{ request('search') }}
                        <a href="{{ route('jobs.index', request()->except('search')) }}" 
                           class="text-white ms-2" style="text-decoration: none;">×</a>
                    </span>
                    @endif
                    
                    @if(request('type'))
                    <span class="badge bg-info d-flex align-items-center">
                        Tipe: {{ $jobTypes[request('type')] ?? request('type') }}
                        <a href="{{ route('jobs.index', request()->except('type')) }}" 
                           class="text-white ms-2" style="text-decoration: none;">×</a>
                    </span>
                    @endif
                    
                    @if(request('location'))
                    <span class="badge bg-success d-flex align-items-center">
                        Lokasi: {{ request('location') }}
                        <a href="{{ route('jobs.index', request()->except('location')) }}" 
                           class="text-white ms-2" style="text-decoration: none;">×</a>
                    </span>
                    @endif
                    
                    @if(request('salary_min'))
                    <span class="badge bg-warning d-flex align-items-center">
                        Gaji Min: Rp {{ number_format(request('salary_min'), 0, ',', '.') }}
                        <a href="{{ route('jobs.index', request()->except('salary_min')) }}" 
                           class="text-white ms-2" style="text-decoration: none;">×</a>
                    </span>
                    @endif
                    
                    @if(request('salary_max'))
                    <span class="badge bg-warning d-flex align-items-center">
                        Gaji Max: Rp {{ number_format(request('salary_max'), 0, ',', '.') }}
                        <a href="{{ route('jobs.index', request()->except('salary_max')) }}" 
                           class="text-white ms-2" style="text-decoration: none;">×</a>
                    </span>
                    @endif
                </div>
                @endif
            </div>

            @if($jobs->count() > 0)
                @foreach($jobs as $job)
                <div class="card job-card mb-3 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-2 text-center mb-3 mb-md-0">
                                <div class="bg-light rounded-circle p-4 d-inline-flex">
                                    @if($job->user->company_logo)
                                        <img src="{{ asset('storage/' . $job->user->company_logo) }}" 
                                             alt="{{ $job->user->company_name }}" 
                                             class="img-fluid" style="max-height: 80px;">
                                    @else
                                        <i class="bi bi-building display-6 text-primary"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7 mb-3 mb-md-0">
                                <h5 class="card-title mb-1">{{ $job->title }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="bi bi-building me-1"></i> 
                                    {{ $job->user->company_name ?? $job->user->name }}
                                </p>
                                <div class="mb-2">
                                    <span class="badge bg-light text-dark me-2">
                                        <i class="bi bi-geo-alt me-1"></i> {{ $job->location }}
                                    </span>
                                    <span class="badge bg-primary badge-job-type">
                                        {{ $job->type_label }}
                                    </span>
                                    @if($job->salary_min && $job->salary_max)
                                    <span class="badge bg-success ms-2">
                                        <i class="bi bi-cash me-1"></i>
                                        Rp {{ number_format($job->salary_min, 0, ',', '.') }} - 
                                        Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                                    </span>
                                    @endif
                                </div>
                                <p class="card-text text-muted mb-0">
                                    {{ Str::limit(strip_tags($job->description), 120) }}
                                </p>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <p class="text-muted small mb-3">
                                    <i class="bi bi-clock me-1"></i>
                                    Deadline: {{ $job->deadline->format('d M Y') }}
                                    <br>
                                    <i class="bi bi-calendar me-1"></i>
                                    Diposting: {{ $job->created_at->diffForHumans() }}
                                </p>
                                <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <!-- Catatan: Semua lowongan ditampilkan tanpa pagination -->
                
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="bi bi-search display-1 text-muted mb-4"></i>
                        <h4 class="mb-3">Tidak ada lowongan yang ditemukan</h4>
                        <p class="text-muted mb-4">
                            @if(request()->anyFilled(['search', 'type', 'location', 'salary_min', 'salary_max']))
                                Coba ubah filter pencarian Anda
                            @else
                                Belum ada lowongan yang tersedia saat ini
                            @endif
                        </p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary">Reset Pencarian</a>
                    </div>
                </div>
            @endif
            
            <!-- Quick Stats -->
            @if($jobs->count() > 0)
            <div class="card border-0 bg-light mt-4">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3 mb-3 mb-md-0">
                            <h5 class="text-primary">{{ $jobs->count() }}</h5>
                            <small class="text-muted">Total Lowongan</small>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <h5 class="text-success">{{ $jobs->where('type', 'full_time')->count() }}</h5>
                            <small class="text-muted">Full Time</small>
                        </div>
                        <div class="col-md-3 mb-3 mb-md-0">
                            <h5 class="text-info">{{ $jobs->where('type', 'remote')->count() }}</h5>
                            <small class="text-muted">Remote</small>
                        </div>
                        <div class="col-md-3">
                            @php
                                $avgSalary = $jobs->where('salary_min', '>', 0)->avg('salary_min');
                            @endphp
                            <h5 class="text-warning">
                                @if($avgSalary)
                                    Rp {{ number_format($avgSalary, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </h5>
                            <small class="text-muted">Rata-rata Gaji</small>
                        </div>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto submit filter form when checkboxes change
        const filterForm = document.getElementById('filter-form');
        const filterInputs = filterForm.querySelectorAll('.job-type-filter, #location-filter, #sort-filter');
        
        filterInputs.forEach(input => {
            input.addEventListener('change', function() {
                // Submit form after a short delay
                setTimeout(() => {
                    filterForm.submit();
                }, 300);
            });
        });
        
        // Salary range validation
        const salaryMin = document.querySelector('input[name="salary_min"]');
        const salaryMax = document.querySelector('input[name="salary_max"]');
        
        if (salaryMin && salaryMax) {
            salaryMax.addEventListener('change', function() {
                if (salaryMin.value && this.value && parseInt(this.value) < parseInt(salaryMin.value)) {
                    alert('Gaji maksimum harus lebih besar dari gaji minimum');
                    this.value = '';
                }
            });
            
            salaryMin.addEventListener('change', function() {
                if (salaryMax.value && this.value && parseInt(this.value) > parseInt(salaryMax.value)) {
                    alert('Gaji minimum harus lebih kecil dari gaji maksimum');
                    this.value = '';
                }
            });
        }
        
        // Quick filter buttons (optional)
        const quickFilterButtons = document.querySelectorAll('.quick-filter');
        quickFilterButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const filterType = this.dataset.filter;
                const filterValue = this.dataset.value;
                
                if (filterType === 'type') {
                    filterForm.querySelector('select[name="type"]').value = filterValue;
                } else if (filterType === 'location') {
                    filterForm.querySelector('select[name="location_filter"]').value = filterValue;
                }
                
                filterForm.submit();
            });
        });
    });
</script>

<style>
    .job-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .job-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .badge-job-type {
        font-size: 0.8em;
        padding: 5px 10px;
    }
    
    .hero-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    @media (max-width: 768px) {
        .hero-section .lead {
            font-size: 1rem;
        }
        
        .job-card .card-body .row {
            text-align: center;
        }
        
        .job-card .card-body .col-md-3 {
            margin-top: 15px;
        }
    }
</style>
@endsection