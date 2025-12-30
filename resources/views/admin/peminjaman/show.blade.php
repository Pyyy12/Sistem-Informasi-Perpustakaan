@extends('layouts.app')

@section('title', 'Detail Peminjaman: ' . $peminjaman->id_peminjaman)

@section('content')

<div class="container-fluid">
    <h1 class="mb-4">Detail Transaksi Peminjaman #{{ $peminjaman->id_peminjaman }}</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Ringkasan Transaksi --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="m-0">Informasi Dasar</h5>
            
            {{-- Tombol Aksi --}}
            @if ($peminjaman->status != 'DIKEMBALIKAN')
                <a href="{{ route('admin.peminjaman.edit', $peminjaman->id_peminjaman) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-undo-alt me-1"></i> Proses Pengembalian
                </a>
            @else
                 <span class="badge bg-success py-2">SEMUA BUKU SUDAH DIKEMBALIKAN</span>
            @endif
        </div>
        
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Nomor Transaksi:</strong> {{ $peminjaman->id_peminjaman }}</p>
                    <p><strong>Anggota:</strong> {{ $peminjaman->anggota->nama ?? 'N/A' }} ({{ $peminjaman->no_anggota }})</p>
                    <p><strong>Status Keseluruhan:</strong> 
                        {{-- Mengakses accessor status dari model Peminjaman --}}
                        @if ($peminjaman->status == 'DIKEMBALIKAN')
                            <span class="badge bg-success">{{ $peminjaman->status }}</span>
                        @elseif ($peminjaman->status == 'TERLAMBAT')
                            <span class="badge bg-danger">{{ $peminjaman->status }}</span>
                        @else
                            <span class="badge bg-warning">{{ $peminjaman->status }}</span>
                        @endif
                    </p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}</p>
                    <p><strong>Batas Pengembalian:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- Detail Buku yang Dipinjam --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-secondary text-white">
            <h5 class="m-0">Detail Item Buku</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No. Dokumen</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <th>Status Item</th>
                            <th>Tanggal Kembali Aktual</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman->details as $detail)
                        <tr>
                            <td>{{ $detail->no_document }}</td>
                            <td>{{ $detail->buku->judul ?? 'Buku Tidak Ditemukan' }}</td>
                            <td>{{ $detail->buku->penulis ?? 'N/A' }}</td>
                            <td>
                                @if ($detail->status_item == 'Dikembalikan')
                                    <span class="badge bg-success">{{ $detail->status_item }}</span>
                                @else
                                    <span class="badge bg-warning">{{ $detail->status_item }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($detail->tanggal_kembali)
                                    {{ \Carbon\Carbon::parse($detail->tanggal_kembali)->translatedFormat('d F Y') }}
                                @else
                                    <span class="text-muted">Belum Kembali</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="text-center mt-4">
        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-primary"><i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Peminjaman</a>
    </div>
</div>

@endsection