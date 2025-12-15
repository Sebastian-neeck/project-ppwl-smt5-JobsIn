@extends('layouts.app')

@section('title', 'Manage Jobs - Admin')

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 sidebar">
            <div class="sidebar-sticky">
                <h5 class="px-3 py-3 border-bottom">Admin Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.users') }}">
                            <i class="bi bi-people me-2"></i> Manage Users
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.jobs') }}">
                            <i class="bi bi-briefcase me-2"></i> Manage Jobs
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 col-lg-10 ms-sm-auto px-md-4">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">Manage Jobs</h1>
                <div class="btn-toolbar mb-2 mb-md-0">
                    <div class="btn-group me-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                    </div>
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
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Company</th>
                                        <th>Location</th>
                                        <th>Type</th>
                                        <th>Salary</th>
                                        <th>Status</th>
                                        <th>Posted</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($jobs as $job)
                                    <tr>
                                        <td>{{ $job->id }}</td>
                                        <td>
                                            <strong>{{ $job->title }}</strong><br>
                                            <small class="text-muted">{{ Str::limit($job->description, 50) }}</small>
                                        </td>
                                        <td>{{ $job->user->company_name ?? $job->user->name }}</td>
                                        <td>{{ $job->location }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $job->type_label }}</span>
                                        </td>
                                        <td>
                                            @if($job->salary_min && $job->salary_max)
                                                Rp {{ number_format($job->salary_min, 0, ',', '.') }} - 
                                                Rp {{ number_format($job->salary_max, 0, ',', '.') }}
                                            @else
                                                <span class="text-muted">Negotiable</span>
                                            @endif
                                        </td>
                                        <td>
                                            <form action="{{ route('admin.jobs.update-status', $job->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                                    <option value="active" {{ $job->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $job->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>{{ $job->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <div class="btn-group btn-group-sm">
                                                <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-outline-info" title="View">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                                <form action="{{ route('admin.jobs.delete', $job->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-outline-danger" 
                                                            onclick="return confirm('Are you sure you want to delete this job?')"
                                                            title="Delete">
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

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center mt-4">
                            {{ $jobs->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-briefcase display-1 text-muted mb-4"></i>
                            <h4>No Jobs Found</h4>
                            <p class="text-muted mb-4">There are no jobs in the system.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Stats -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h6 class="card-title">Total Jobs</h6>
                            <h3>{{ $jobs->total() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h6 class="card-title">Active Jobs</h6>
                            <h3>{{ $jobs->where('status', 'active')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h6 class="card-title">Full Time</h6>
                            <h3>{{ $jobs->where('type', 'full_time')->count() }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h6 class="card-title">Remote Jobs</h6>
                            <h3>{{ $jobs->where('type', 'remote')->count() }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection