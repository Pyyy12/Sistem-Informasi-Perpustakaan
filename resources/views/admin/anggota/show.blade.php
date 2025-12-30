@extends('layouts.app') 

@section('content')
    <div class="container py-4">
        <h1 class="text-primary mb-4">Detail Anggota: {{ $anggota->nama }}</h1>
        
        {{-- Tombol Kembali (Menggunakan URI Langsung: /admin/anggota) --}}
        <a href="/admin/anggota" class="btn btn-secondary mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Daftar
        </a>

        <div class="card">
            <div class="card-header bg-info text-white">
                Informasi Lengkap Anggota
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr>
                        <th style="width: 25%;">Nomor Anggota</th>
                        <td>: {{ $anggota->no_anggota }}</td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td>: {{ $anggota->nama }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Identitas</th>
                        <td>: {{ $anggota->no_identitas }}</td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td>: {{ $anggota->alamat }}</td>
                    </tr>
                    <tr>
                        <th>Nomor Telepon</th>
                        <td>: {{ $anggota->no_telp }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>: 
                            {{-- LOGIKA STATUS BADGE --}}
                            @if ($anggota->status == 'Mahasiswa')
                                <span class="badge bg-primary">Mahasiswa</span>
                            @elseif ($anggota->status == 'Dosen')
                                <span class="badge bg-success">Dosen</span>
                            @elseif ($anggota->status == 'Dosen Luar')
                                <span class="badge bg-warning text-dark">Dosen Luar</span>
                            @elseif ($anggota->status == 'Non Aktif')
                                <span class="badge bg-danger">Non Aktif</span>
                            @else
                                <span class="badge bg-secondary">{{ $anggota->status }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Tanggal Bergabung</th>
                        <td>: {{ $anggota->created_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>
            </div>
            <div class="card-footer text-end">
                {{-- Tombol Edit (Menggunakan URI Langsung: /admin/anggota/{id}/edit) --}}
                <a href="/admin/anggota/{{ $anggota->id }}/edit" class="btn btn-warning">Edit Data</a>
            </div>
        </div>
    </div>
@endsection