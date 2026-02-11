@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-lg">
    <div class="card-header bg-gradient-primary text-white">
        <h4 class="mb-0"><i class="bi bi-book-half me-2"></i> Detail Mata Kuliah</h4>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <table class="table table-hover table-striped">
                    <tr>
                        <th width="30%" class="bg-light-blue text-white">Kode MK</th>
                        <td><strong class="text-primary">{{ $matakuliah->kode_mk }}</strong></td>
                    </tr>
                    <tr>
                        <th class="bg-light-blue text-white">Nama Mata Kuliah</th>
                        <td class="fw-semibold">{{ $matakuliah->nama_mk }}</td>
                    </tr>
                    <tr>
                        <th class="bg-light-blue text-white">SKS</th>
                        <td>
                            <span class="badge bg-gradient-success rounded-pill px-3 py-2">
                                <i class="bi bi-credit-card me-1"></i> {{ $matakuliah->sks }} SKS
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light-blue text-white">Semester</th>
                        <td>
                            <span class="badge bg-gradient-info rounded-pill px-3 py-2">
                                <i class="bi bi-calendar3 me-1"></i> Semester {{ $matakuliah->semester }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light-blue text-white">Dibuat</th>
                        <td class="text-muted">
                            <i class="bi bi-clock-history me-1"></i> {{ $matakuliah->created_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                    <tr>
                        <th class="bg-light-blue text-white">Diperbarui</th>
                        <td class="text-muted">
                            <i class="bi bi-arrow-repeat me-1"></i> {{ $matakuliah->updated_at->format('d/m/Y H:i') }}
                        </td>
                    </tr>
                </table>
            </div>
            
            <div class="col-md-4">
                <div class="card bg-light border-0">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-book text-primary" style="font-size: 4rem;"></i>
                        </div>
                        <h5 class="text-purple">{{ $matakuliah->nama_mk }}</h5>
                        <p class="text-muted small">Kode: {{ $matakuliah->kode_mk }}</p>
                        <div class="d-flex justify-content-around mt-3">
                            <div class="text-center">
                                <div class="bg-blue p-2 rounded-circle d-inline-block">
                                    <i class="bi bi-123 text-white"></i>
                                </div>
                                <div class="mt-2">
                                    <div class="fw-bold text-blue">{{ $matakuliah->sks }}</div>
                                    <small class="text-muted">SKS</small>
                                </div>
                            </div>
                            <div class="text-center">
                                <div class="bg-green p-2 rounded-circle d-inline-block">
                                    <i class="bi bi-calendar-month text-white"></i>
                                </div>
                                <div class="mt-2">
                                    <div class="fw-bold text-green">{{ $matakuliah->semester }}</div>
                                    <small class="text-muted">Semester</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mt-4 d-flex gap-2">
            <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left-circle me-1"></i> Kembali ke Daftar
            </a>
            <a href="{{ route('matakuliah.edit', $matakuliah->kode_mk) }}" class="btn btn-gradient-warning">
                <i class="bi bi-pencil-square me-1"></i> Edit Data
            </a>
            <form action="{{ route('matakuliah.destroy', $matakuliah->kode_mk) }}" 
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-gradient-danger" 
                        onclick="return confirm('Yakin menghapus {{ $matakuliah->nama_mk }}?')">
                    <i class="bi bi-trash3 me-1"></i> Hapus
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
    }
    .bg-gradient-success {
        background: linear-gradient(135deg, #4CAF50 0%, #2E7D32 100%) !important;
    }
    .bg-gradient-info {
        background: linear-gradient(135deg, #00bcd4 0%, #00838f 100%) !important;
    }
    .bg-gradient-warning {
        background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%) !important;
    }
    .bg-gradient-danger {
        background: linear-gradient(135deg, #f44336 0%, #d32f2f 100%) !important;
    }
    .bg-light-blue {
        background: linear-gradient(135deg, #2196F3 0%, #0D47A1 100%) !important;
    }
    .text-purple {
        color: #6a11cb !important;
    }
    .bg-blue {
        background-color: #2196F3 !important;
    }
    .bg-green {
        background-color: #4CAF50 !important;
    }
    .text-blue {
        color: #2196F3 !important;
    }
    .text-green {
        color: #4CAF50 !important;
    }
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(0, 0, 0, 0.02);
    }
    .table-hover tbody tr:hover {
        background-color: rgba(103, 126, 234, 0.1);
    }
    .shadow-lg {
        box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.175) !important;
    }
</style>
@endsection