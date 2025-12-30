@extends('layouts.app')

@section('title', 'Manajemen Koleksi Buku')

@section('content')

    <h1 class="mb-4">Daftar Koleksi Buku</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0 font-weight-bold text-primary">Data Koleksi Buku</h5>
            <a href="{{ route('admin.buku.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-lg"></i> Tambah Buku Baru
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No. Dokumen</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun Terbit</th>
                            <th>Stok</th> {{-- DIUBAH: Mengganti Total Stok --}}
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                            <tr>
                                <td>{{ $item->no_document }}</td>
                                <td>{{ $item->judul }}</td>
                                <td>{{ $item->penulis }}</td>
                                <td>{{ $item->tahun_terbit }}</td>
                                
                                {{-- KOLOM STOK (Dulu jumlah_dokumen, sekarang dianggap Stok Tersedia) --}}
                                <td>
                                    <span class="badge bg-{{ $item->jumlah_dokumen > 0 ? 'success' : 'danger' }}">
                                        {{ $item->jumlah_dokumen }}
                                    </span>
                                </td>
                                
                                {{-- MENGHAPUS KOLOM JUMLAH TERSEDIA --}}
                                
                                <td>
                                    <a href="{{ route('admin.buku.edit', $item->no_document) }}" class="btn btn-warning btn-sm me-1"><i class="fas fa-pencil-alt"></i> Edit</a>
                                    
                                    <form action="{{ route('admin.buku.destroy', $item->no_document) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Belum ada koleksi buku.</td> {{-- DIGANTI: colspan disesuaikan (7 menjadi 6) --}}
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            {{-- Paginasi --}}
            <div class="d-flex justify-content-center">
                {{ $buku->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endsection