@extends('layouts.app')

@section('title', 'Daftar Transaksi Peminjaman')

@section('content')
<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Daftar Transaksi Peminjaman</h5>
            <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus me-1"></i> Buat Peminjaman Baru
            </a>
        </div>
        
        <div class="card-body pb-0">
            <form action="{{ route('admin.peminjaman.index') }}" method="GET" class="mb-4">
                <div class="input-group">
                    <input type="text" 
                           name="search" 
                           class="form-control" 
                           placeholder="Cari ID Peminjaman atau Nama Anggota..." 
                           value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="fas fa-search"></i> Cari
                    </button>
                    @if (request('search'))
                        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-outline-danger">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
        <div class="card-body pt-0">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>ID PJM</th>
                            <th>Anggota</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($peminjaman as $item)
                        @php
                            // Mengambil status virtual dari Accessor di Model Peminjaman
                            $status_peminjaman = $item->status; 
                            
                            // Logika terlambat menggunakan status virtual dan tanggal kembali
                            $is_late = $status_peminjaman == 'DIPINJAM' && \Carbon\Carbon::now()->greaterThan($item->tanggal_kembali);
                        @endphp
                        <tr class="{{ $is_late ? 'table-danger' : '' }}">
                            <td><a href="{{ route('admin.peminjaman.show', $item->id_peminjaman) }}" class="fw-bold text-primary">{{ $item->id_peminjaman }}</a></td>
                            <td>{{ $item->anggota->nama ?? 'Anggota Dihapus' }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="{{ $is_late ? 'fw-bold' : '' }}">
                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}
                            </td>
                            <td>
                                <span class="badge bg-{{ $status_peminjaman == 'Dikembalikan' ? 'success' : ($is_late ? 'danger' : 'warning') }}">
                                    {{ $status_peminjaman }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.peminjaman.show', $item->id_peminjaman) }}" class="btn btn-sm btn-info me-1" title="Detail & Proses">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                                
                                {{-- Tombol Edit/Pengembalian hanya tampil jika status masih DIPINJAM --}}
                                @if ($status_peminjaman != 'DIKEMBALIKAN')
                                <a href="{{ route('admin.peminjaman.edit', $item->id_peminjaman) }}" class="btn btn-sm btn-success" title="Proses Pengembalian">
                                    <i class="fas fa-undo"></i> Edit
                                </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Tidak ada data transaksi peminjaman.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center">
                {{ $peminjaman->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>
</div>
@endsection