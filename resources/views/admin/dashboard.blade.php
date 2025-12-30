@extends('layouts.app')

@section('title', 'Dashboard Admin Perpustakaan')

@section('content')

{{-- Bagian Pemberitahuan --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card bg-primary text-white shadow-sm mb-4 border-0 rounded-3">
    <div class="card-body py-4">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="h4 mb-1 d-flex align-items-center fw-bold">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard Perpustakaan
                </h2>
                <p class="mb-0 small opacity-75">
                    Politeknik STMI Jakarta – Selamat bekerja, {{ Auth::user()->name }}!
                </p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase mb-1">Total Buku</div>
                <div class="h2 fw-bold mb-0">{{ $totalBuku }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase mb-1">Total Jurnal</div>
                <div class="h2 fw-bold mb-0">{{ $totalJurnal }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0 border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-muted small fw-bold text-uppercase mb-1">Tugas Akhir</div>
                <div class="h2 fw-bold mb-0">{{ $totalTA }}</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mb-4 rounded-3 text-center border-0 bg-light">
    <div class="card-body py-4">
        <h5 class="mb-0 text-secondary fw-bold">Total Seluruh Dokumen</h5>
        <h1 class="display-2 fw-bold my-1 text-dark">{{ $totalKoleksi }}</h1>
    </div>
</div>

<h3 class="h6 text-uppercase fw-bold mb-3 mt-4 text-secondary"><i class="bi bi-clock-history me-2"></i> Aktivitas Peminjaman Terbaru</h3>

<div class="card shadow-sm mb-4 rounded-3 border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-secondary">
                    <tr>
                        <th class="ps-4 py-3">Peminjam</th>
                        <th class="py-3">Judul Koleksi</th>
                        <th class="py-3">Tanggal Pinjam</th>
                        <th class="py-3">Status</th>
                        <th class="text-center py-3">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aktivitasTerbaru as $pinjam)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $pinjam->anggota->nama ?? 'N/A' }}</div>
                            <small class="text-muted">{{ $pinjam->no_anggota }}</small>
                        </td>
                        <td>
                            @if($pinjam->detailPeminjaman && $pinjam->detailPeminjaman->isNotEmpty())
                                {{ $pinjam->detailPeminjaman->first()->buku->judul ?? 'Judul Tidak Ada' }}
                                @if($pinjam->detailPeminjaman->count() > 1)
                                    <span class="badge bg-light text-primary border small">+{{ $pinjam->detailPeminjaman->count() - 1 }} koleksi</span>
                                @endif
                            @else
                                <span class="text-muted">Tidak ada detail</span>
                            @endif
                        </td>
                        <td>{{ \Carbon\Carbon::parse($pinjam->tanggal_pinjam)->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge rounded-pill px-3 {{ $pinjam->status == 'Dikembalikan' ? 'bg-success' : 'bg-warning text-dark' }}">
                                {{ $pinjam->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.peminjaman.show', $pinjam->id_peminjaman) }}" class="btn btn-sm btn-light border">Detail</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">Belum ada riwayat peminjaman terbaru.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection