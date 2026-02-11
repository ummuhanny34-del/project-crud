@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header bg-warning">
        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Mata Kuliah</h4>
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

        <form action="{{ route('matakuliah.update', $matakuliah->kode_mk) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                <input type="text" class="form-control bg-light" 
                       id="kode_mk" value="{{ $matakuliah->kode_mk }}" readonly>
                <small class="text-muted">Kode tidak dapat diubah.</small>
            </div>
            
            <div class="mb-3">
                <label for="nama_mk" class="form-label">Nama Mata Kuliah *</label>
                <input type="text" class="form-control @error('nama_mk') is-invalid @enderror" 
                       id="nama_mk" name="nama_mk" 
                       value="{{ old('nama_mk', $matakuliah->nama_mk) }}" 
                       maxlength="100" required>
                @error('nama_mk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="sks" class="form-label">SKS *</label>
                    <input type="number" class="form-control @error('sks') is-invalid @enderror" 
                           id="sks" name="sks" 
                           value="{{ old('sks', $matakuliah->sks) }}" 
                           min="1" max="6" required>
                    @error('sks')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="col-md-6 mb-3">
                    <label for="semester" class="form-label">Semester *</label>
                    <input type="number" class="form-control @error('semester') is-invalid @enderror" 
                           id="semester" name="semester" 
                           value="{{ old('semester', $matakuliah->semester) }}" 
                           min="1" max="8" required>
                    @error('semester')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            
            <div class="d-flex justify-content-between mt-4">
                <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Batal
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-circle"></i> Update Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection