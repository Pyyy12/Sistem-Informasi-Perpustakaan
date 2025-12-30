@extends('layouts.app')

@section('title', 'Edit Anggota: ' . $anggotum->nama)

@section('content')

    <h1 class="mb-4">Edit Anggota: {{ $anggotum->nama }}</h1>

    <div class="card shadow mb-4">
        <div class="card-header">
            Form Edit Anggota
        </div>
        <div class="card-body">
            <form action="{{ route('admin.anggota.update', $anggotum->no_anggota) }}" method="POST">
                @csrf
                @method('PUT') 
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $anggotum->nama) }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="no_telp" class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control" id="no_telp" name="no_telp" value="{{ old('no_telp', $anggotum->no_telp) }}" required>
                </div>
                
                <div class="mb-3">
                    <label for="no_identitas" class="form-label">No. Identitas (KTP/NIM/NIP)</label>
                    <input type="text" class="form-control" id="no_identitas" name="no_identitas" value="{{ old('no_identitas', $anggotum->no_identitas) }}">
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status Anggota</label>
                    <select class="form-select" id="status" name="status" required>
                        <option value="">Pilih Status</option>
                        @php
                            $statuses = ['Mahasiswa', 'Dosen', 'Dosen Luar', 'Non Aktif'];
                        @endphp
                        @foreach ($statuses as $status)
                            <option value="{{ $status }}" {{ old('status', $anggotum->status) == $status ? 'selected' : '' }}>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea class="form-control" id="alamat" name="alamat" rows="3">{{ old('alamat', $anggotum->alamat) }}</textarea>
                </div>

                <button type="submit" class="btn btn-success"><i class="bi bi-arrow-up"></i> Perbarui Anggota</button>
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection