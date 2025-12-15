@extends('layouts.app')

@section('title', 'Buat Lowongan Baru - HRD')

@section('content')
<div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('hrd.dashboard') }}">Dashboard HRD</a></li>
            <li class="breadcrumb-item"><a href="{{ route('hrd.jobs') }}">Lowongan Saya</a></li>
            <li class="breadcrumb-item active">Buat Lowongan Baru</li>
        </ol>
    </nav>

    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-plus-circle me-2"></i> Buat Lowongan Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('hrd.jobs.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="title" class="form-label">Judul Posisi *</label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label">Lokasi Kerja *</label>
                                <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                       id="location" name="location" value="{{ old('location') }}" required>
                                @error('location')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="type" class="form-label">Tipe Pekerjaan *</label>
                                <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                                    <option value="">Pilih Tipe Pekerjaan</option>
                                    <option value="full_time" {{ old('type') == 'full_time' ? 'selected' : '' }}>Full Time</option>
                                    <option value="part_time" {{ old('type') == 'part_time' ? 'selected' : '' }}>Part Time</option>
                                    <option value="contract" {{ old('type') == 'contract' ? 'selected' : '' }}>Kontrak</option>
                                    <option value="remote" {{ old('type') == 'remote' ? 'selected' : '' }}>Remote</option>
                                </select>
                                @error('type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="salary_min" class="form-label">Gaji Minimum (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('salary_min') is-invalid @enderror" 
                                           id="salary_min" name="salary_min" value="{{ old('salary_min') }}" 
                                           min="0" max="99999999999999" step="100000">
                                </div>
                                @error('salary_min')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maksimal: Rp 99,999,999,999,999.99</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="salary_max" class="form-label">Gaji Maksimum (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control @error('salary_max') is-invalid @enderror" 
                                           id="salary_max" name="salary_max" value="{{ old('salary_max') }}" 
                                           min="0" max="99999999999999" step="100000">
                                </div>
                                @error('salary_max')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Maksimal: Rp 99,999,999,999,999.99</small>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="deadline" class="form-label">Batas Akhir Pendaftaran *</label>
                            <input type="date" class="form-control @error('deadline') is-invalid @enderror" 
                                   id="deadline" name="deadline" value="{{ old('deadline') }}" required 
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                            @error('deadline')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi Pekerjaan *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Jelaskan secara detail tentang pekerjaan ini</small>
                        </div>

                        <div class="mb-4">
                            <label for="requirements" class="form-label">Persyaratan *</label>
                            <textarea class="form-control @error('requirements') is-invalid @enderror" 
                                      id="requirements" name="requirements" rows="5" required>{{ old('requirements') }}</textarea>
                            @error('requirements')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Sebutkan kualifikasi, skill, dan pengalaman yang dibutuhkan</small>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('hrd.jobs') }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i> Simpan Lowongan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="card mt-4 border-info">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="bi bi-lightbulb me-2"></i> Tips Membuat Lowongan yang Menarik</h6>
                </div>
                <div class="card-body">
                    <ul class="mb-0">
                        <li>Gunakan judul yang jelas dan deskriptif</li>
                        <li>Sebutkan benefit dan fasilitas yang ditawarkan</li>
                        <li>Jelaskan budaya kerja perusahaan</li>
                        <li><strong>Format Gaji:</strong> Rp 5.000.000 - Rp 10.000.000 (Maksimal bisa sampai Rp 99,999,999,999,999.99)</li>
                        <li>Buat persyaratan yang realistis dan jelas</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Set minimum date untuk deadline (besok)
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const tomorrowFormatted = tomorrow.toISOString().split('T')[0];
        document.getElementById('deadline').min = tomorrowFormatted;
        
        // Validasi salary
        const salaryMin = document.getElementById('salary_min');
        const salaryMax = document.getElementById('salary_max');
        
        function validateSalaries() {
            if (salaryMin.value && salaryMax.value) {
                const min = parseFloat(salaryMin.value);
                const max = parseFloat(salaryMax.value);
                
                if (max <= min) {
                    alert('⚠️ Gaji maksimum harus lebih besar dari gaji minimum');
                    salaryMax.value = '';
                    salaryMax.focus();
                    return false;
                }
            }
            return true;
        }
        
        if (salaryMax && salaryMin) {
            salaryMax.addEventListener('blur', validateSalaries);
            salaryMin.addEventListener('blur', function() {
                if (salaryMax.value) {
                    validateSalaries();
                }
            });
        }
    });
</script>
@endsection
@endsection