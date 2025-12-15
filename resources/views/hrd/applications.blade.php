@extends('layouts.app')

@section('title', 'Lamaran Masuk - HRD')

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
                        <a class="nav-link" href="{{ route('hrd.jobs') }}">
                            <i class="bi bi-briefcase me-2"></i> Lowongan Saya
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('hrd.applications') }}">
                            <i class="bi bi-file-earmark-text me-2"></i> Lamaran Masuk
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Lamaran Masuk</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                    </div>
                </div>
            </div>

            <!-- Applications Table -->
            <div class="card shadow-sm">
                <div class="card-body">
                    @if($applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Pelamar</th>
                                        <th>Posisi</th>
                                        <th>Email</th>
                                        <th>Telepon</th>
                                        <th>Tanggal Lamar</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($applications as $application)
                                    <tr>
                                        <td>
                                            <strong>{{ $application->user->name }}</strong><br>
                                            <small class="text-muted">CV: 
                                                <a href="{{ route('download.resume', $application->id) }}" target="_blank">
                                                    Download
                                                </a>
                                            </small>
                                        </td>
                                        <td>{{ $application->job->title }}</td>
                                        <td>{{ $application->user->email }}</td>
                                        <td>{{ $application->user->phone ?? '-' }}</td>
                                        <td>{{ $application->created_at->format('d M Y') }}</td>
                                        <td>
                                            <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                    <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                    <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                    <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-info" data-bs-toggle="modal" 
                                                    data-bs-target="#viewModal{{ $application->id }}">
                                                <i class="bi bi-eye"></i> Lihat
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Modal -->
                                    <div class="modal fade" id="viewModal{{ $application->id }}" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Detail Lamaran</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <h6>Data Pelamar</h6>
                                                    <p><strong>Nama:</strong> {{ $application->user->name }}</p>
                                                    <p><strong>Email:</strong> {{ $application->user->email }}</p>
                                                    <p><strong>Telepon:</strong> {{ $application->user->phone ?? '-' }}</p>
                                                    <p><strong>Alamat:</strong> {{ $application->user->address ?? '-' }}</p>
                                                    
                                                    <hr>
                                                    <h6>Surat Lamaran</h6>
                                                    <div class="border p-3 rounded bg-light">
                                                        {{ $application->cover_letter }}
                                                    </div>
                                                    
                                                    <hr>
                                                    <h6>Update Status</h6>
                                                    <form action="{{ route('hrd.applications.update-status', $application->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select name="status" class="form-select">
                                                                <option value="pending" {{ $application->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                                                <option value="reviewed" {{ $application->status == 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                                                <option value="accepted" {{ $application->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                                                <option value="rejected" {{ $application->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                            </select>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label class="form-label">Catatan (Opsional)</label>
                                                            <textarea name="notes" class="form-control" rows="3">{{ $application->notes }}</textarea>
                                                        </div>
                                                        <button type="submit" class="btn btn-primary">Update Status</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $applications->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-file-earmark-text display-1 text-muted mb-4"></i>
                            <h4>Belum ada lamaran masuk</h4>
                            <p class="text-muted mb-4">Belum ada pelamar untuk lowongan Anda</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection