@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center bg-success text-white">
        <h4 class="mb-0"><i class="bi bi-book"></i> Data Mata Kuliah</h4>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-light">
            <i class="bi bi-plus-circle"></i> Tambah Mata Kuliah
        </a>
    </div>
    
    <div class="card-body">
        @if($matakuliahs && $matakuliahs->count() > 0)
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>Kode MK</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Semester</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($matakuliahs as $mk)
                    <tr>
                        <td><strong>{{ $mk->kode_mk }}</strong></td>
                        <td>{{ $mk->nama_mk }}</td>
                        <td><span class="badge bg-primary">{{ $mk->sks }} SKS</span></td>
                        <td><span class="badge bg-info">Semester {{ $mk->semester }}</span></td>
                        <td>
                            <a href="{{ route('matakuliah.show', $mk->kode_mk) }}" 
                               class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i>
                            </a>
                            <a href="{{ route('matakuliah.edit', $mk->kode_mk) }}" 
                               class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('matakuliah.destroy', $mk->kode_mk) }}" 
                                  method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" 
                                        onclick="return confirm('Yakin menghapus {{ $mk->nama_mk }}?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Belum ada data mata kuliah. 
            <a href="{{ route('matakuliah.create') }}" class="alert-link">Klik untuk menambahkan</a>.
        </div>
        @endif
    </div>
</div>
@endsection