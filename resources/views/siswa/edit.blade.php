@extends('layout')

@section('title', 'Edit Siswa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-lg border-0 rounded-4">
            <div class="card-header bg-warning text-dark rounded-top-4">
                <h4 class="mb-0">Edit Siswa</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="nama" value="{{ $siswa->nama }}" class="form-control" placeholder="Masukkan nama siswa" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" value="{{ $siswa->kelas }}" class="form-control" placeholder="Masukkan kelas" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jurusan</label>
                        <input type="text" name="jurusan" value="{{ $siswa->jurusan }}" class="form-control" placeholder="Masukkan jurusan" required>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-warning text-dark">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
