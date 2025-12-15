@extends('layouts.app')

@section('title', 'Lowongan Saya - HRD')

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
                        <a class="nav-link" href="{{ route('hrd.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('hrd.jobs') }}">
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
                <h1 class="h2">Lowongan Saya</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <a href="{{ route('hrd.jobs.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i> Buat Lowongan Baru
                    </a>
                </div>
            </div>

            <!-- Jobs Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($jobs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Posisi</th>
                                        <th>Lokasi</th>
                                        <th>Tipe</th>
                                        <th>Gaji</th>
                                        <th>Deadline</th>
                                        <th>Status</th>
                                        <th>Lamaran</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $job)
                                    <tr>
                                        <td>
                                            <strong>{{ $job->title }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($job->description, 50) }}</small>
                                        </td>
                                        <td>{{ $job->location }}</td>
                                        <td>
                                            @php
                                                $typeLabels = [
                                                    'full_time' => 'Full Time',
                                                    'part_time' => 'Part Time',
                                                    'contract' => 'Kontrak',
                                                    'remote' => 'Remote'
                                                ];
                                            @endphp
                                            <span class="badge bg-primary">{{ $typeLabels[$job->type] ?? $job->type }}</span>
                                        </td>
                                        <td>
                                            @if($job->salary_min && $job->salary_max)
                                                <span data-bs-toggle="tooltip" data-bs-placement="top" 
                                                      title="Maksimal bisa sampai Rp 99,999,999,999,999.99">
                                                    Rp {{ number_format($job->salary_min, 0, ',', '.') }} - 
                                                    Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                                                </span>
                                            @else
                                                <span class="text-muted">Negosiasi</span>
                                            @endif
                                        </td>
                                        <td>{{ $job->deadline->format('d M Y') }}</td>
                                        <td>
                                            <span class="badge bg-{{ $job->status == 'active' ? 'success' : 'secondary' }}">
                                                {{ $job->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                {{ $job->applications_count ?? 0 }} lamaran
                                            </span>
                                        </td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('hrd.jobs.edit', $job->id) }}" class="btn btn-outline-primary">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="#" class="btn btn-outline-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form action="{{ route('hrd.jobs.delete', $job->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Hapus lowongan ini?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- PAGINATION DENGAN CSS FIX -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $jobs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-briefcase display-1 text-muted mb-4"></i>
                            <h4>Belum ada lowongan</h4>
                            <p class="text-muted mb-4">Mulai pasang lowongan pertama Anda untuk menarik kandidat</p>
                            <a href="{{ route('hrd.jobs.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle me-2"></i> Buat Lowongan Pertama
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Lowongan</h6>
                            <h3>{{ $jobs->total() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6 class="card-title">Lowongan Aktif</h6>
                            <h3>{{ $jobs->where('status', 'active')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Pelamar</h6>
                            <h3>{{ $totalApplicants ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6 class="card-title">Menunggu Review</h6>
                            <h3>{{ $pendingApplications ?? 0 }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Initialize tooltips
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endsection
@endsection