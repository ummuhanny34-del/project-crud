@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Mata Kuliah Baru</h4>
    </div>
    
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('matakuliah.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="kode_mk" class="form-label">Kode Mata Kuliah *</label>
                    <input type="text" class="form-control @error('kode_mk') is-invalid @enderror" 
                           id="kode_mk" name="kode_mk" value="{{ old('kode_mk') }}" 
                           placeholder="Contoh: MK001" maxlength="10" required>
                    @error('kode_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Kode unik, maksimal 10 karakter</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="nama_mk" class="form-label">Nama Mata Kuliah *</label>
                    <input type="text" class="form-control @error('nama_mk') is-invalid @enderror" 
                           id="nama_mk" name="nama_mk" value="{{ old('nama_mk') }}" 
                           placeholder="Contoh: Pemrograman Web" maxlength="100" required>
                    @error('nama_mk')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sks" class="form-label">SKS *</label>
                    <input type="number" class="form-control @error('sks') is-invalid @enderror" 
                           id="sks" name="sks" value="{{ old('sks') }}" 
                           min="1" max="6" required>
                    @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">1-6 SKS</small>
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="semester" class="form-label">Semester *</label>
                    <input type="number" class="form-control @error('semester') is-invalid @enderror" 
                           id="semester" name="semester" value="{{ old('semester') }}" 
                           min="1" max="8" required>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">1-8 Semester</small>
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Kembali
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save"></i> Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection