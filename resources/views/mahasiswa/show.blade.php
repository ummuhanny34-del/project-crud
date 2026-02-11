@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Detail Mahasiswa</h4>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <table class="table table-bordered">
                    <tr>
                        <th width="30%">NIM</th>
                        <td>{{ $mahasiswa->nim }}</td>
                    </tr>
                    <tr>
                        <th>Nama</th>
                        <td>{{ $mahasiswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>{{ $mahasiswa->kelas }}</td>
                    </tr>
                    <tr>
                        <th>Mata Kuliah</th>
                        <td>{{ $mahasiswa->matakuliah }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat</th>
                        <td>{{ $mahasiswa->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Diperbarui</th>
                        <td>{{ $mahasiswa->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
        
        <div class="mt-3">
            <a href="{{ route('mahasiswa.edit', $mahasiswa->nim) }}" class="btn btn-warning">
                Edit Data
            </a>
            <form action="{{ route('mahasiswa.destroy', $mahasiswa->nim) }}" 
                  method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" 
                        onclick="return confirm('Yakin menghapus data ini?')">
                    Hapus Data
                </button>
            </form>
        </div>
    </div>
</div>
@endsection