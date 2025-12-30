@extends('layouts.app')

@section('title', 'Detail Buku: ' . $buku->judul)

@section('content')

    <h1 class="mb-4">Detail Koleksi Buku</h1>
    <h3 class="mb-4 text-primary">{{ $buku->judul }}</h3>

    <div class="row mb-4">
        <div class="col-12 text-end">
            <a href="{{ route('admin.buku.edit', $buku->no_document) }}" class="btn btn-warning me-2"><i class="fas fa-pencil-alt"></i> Edit Buku</a>
            <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">
            
            <h4 class="mb-3 text-info"><i class="fas fa-warehouse me-2"></i> Status Stok & Identitas</h4>
            <div class="row mb-4 detail-section">
                <div class="col-md-4">
                    <strong>No. Dokumen:</strong>
                    <p class="fs-5">{{ $buku->no_document }}</p>
                </div>
                <div class="col-md-4">
                    <strong>Kode Panggil (Call Number):</strong>
                    <p class="fs-5">{{ $buku->kode_panggil ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <strong>Total Stok/Eksemplar:</strong>
                    <p class="fs-5 text-dark">{{ $buku->jumlah_dokumen }}</p>
                </div>
                <div class="col-md-4">
                    <strong>Stok Tersedia:</strong>
                    <p class="fs-5 text-{{ $buku->jumlah_tersedia > 0 ? 'success' : 'danger' }}">{{ $buku->jumlah_tersedia }}</p>
                </div>
                <div class="col-md-4">
                    <strong>Jenis Dokumen:</strong>
                    <p class="fs-5">{{ $buku->jenis_dokumen ?? '-' }}</p>
                </div>
                <div class="col-md-4">
                    <strong>Lokasi Dokumen:</strong>
                    <p class="fs-5">{{ $buku->lokasi_dokumen ?? '-' }}</p>
                </div>
            </div>

            <h4 class="mb-3 text-info"><i class="fas fa-clipboard-list me-2"></i> Metadata Bibliografi</h4>
            <table class="table table-sm table-striped">
                <tbody>
                    <tr><th>Penulis</th><td>{{ $buku->penulis ?? '-' }}</td></tr>
                    <tr><th>Penulis Badan</th><td>{{ $buku->penulis_badan ?? '-' }}</td></tr>
                    <tr><th>Pernyataan Tanggung Jawab</th><td>{{ $buku->pertanggungjawaban ?? '-' }}</td></tr>
                    <tr><th>Penerbit & Tahun</th><td>{{ $buku->nama_penerbit ?? '-' }} ({{ $buku->lokasi_penerbit ?? '-' }}) , {{ $buku->tahun_terbit ?? '-' }}</td></tr>
                    <tr><th>Edisi / Seri</th><td>{{ $buku->edisi ?? '-' }} / {{ $buku->seri ?? '-' }}</td></tr>
                    <tr><th>Judul Pararel</th><td>{{ $buku->judul_pararel ?? '-' }}</td></tr>
                    <tr><th>Judul Lain</th><td>{{ $buku->judul_lain ?? '-' }}</td></tr>
                    <tr><th>Bahasa Teks</th><td>{{ $buku->bahasa_teks ?? '-' }}</td></tr>
                    <tr><th>Kategori / Subyek</th><td>{{ $buku->kategori ?? '-' }} / {{ $buku->subyek ?? '-' }}</td></tr>
                    <tr><th>Deskripsi Fisik</th><td>{{ $buku->deskripsi_fisik ?? '-' }}</td></tr>
                </tbody>
            </table>
            
            <h4 class="mb-3 mt-4 text-info"><i class="fas fa-sticky-note me-2"></i> Catatan</h4>
            <div class="row">
                <div class="col-md-6">
                    <strong>Catatan Umum:</strong>
                    <p class="text-muted">{{ $buku->catatan_umum ?? 'Tidak ada catatan umum.' }}</p>
                </div>
                <div class="col-md-6">
                    <strong>Catatan Isi:</strong>
                    <p class="text-muted">{{ $buku->catatan_isi ?? 'Tidak ada catatan isi.' }}</p>
                </div>
            </div>

            <h4 class="mb-3 mt-4 text-info"><i class="fas fa-file-invoice me-2"></i> Data Administrasi</h4>
            <table class="table table-sm">
                <tr><th>Dokumentalis</th><td>{{ $buku->dokumentalis ?? '-' }}</td></tr>
                <tr><th>Tanggal Ketik (Katalog)</th><td>{{ $buku->tanggal_ketik ? \Carbon\Carbon::parse($buku->tanggal_ketik)->format('d M Y') : '-' }}</td></tr>
                <tr><th>Status Sumbangan</th><td><span class="badge bg-{{ $buku->buku_sumbangan == 'Ya' ? 'info' : 'secondary' }}">{{ $buku->buku_sumbangan }}</span></td></tr>
                <tr><th>Dibuat Pada</th><td>{{ $buku->created_at->format('d M Y H:i') }}</td></tr>
                <tr><th>Terakhir Diubah</th><td>{{ $buku->updated_at->format('d M Y H:i') }}</td></tr>
            </table>

        </div>
    </div>
@endsection