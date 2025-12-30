@extends('layouts.app')

@section('title', 'Proses Pengembalian: ' . $peminjaman->no_peminjaman)

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Form Pengembalian Buku</h1>

    <div class="alert alert-info shadow-sm mb-4">
        Memproses pengembalian untuk No. Peminjaman: <strong>{{ $peminjaman->no_peminjaman }}</strong> oleh <strong>{{ $peminjaman->anggota->nama ?? 'N/A' }}</strong>.
        Batas Kembali: **{{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali_seharusnya)->translatedFormat('d F Y') }}**.
    </div>

    @if ($hari_terlambat > 0)
    <div class="alert alert-danger shadow-sm mb-4">
        <i class="fas fa-clock me-2"></i> **TERLAMBAT!** Durasi Keterlambatan: **{{ $hari_terlambat }} hari**.
        Total Denda Saat Ini: **Rp {{ number_format($total_denda, 0, ',', '.') }}** (Perlu dibayarkan oleh anggota).
    </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Terdapat kesalahan:</h6>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-list-check me-2"></i> Pilih Buku yang Dikembalikan Hari Ini
        </div>
        <div class="card-body">
            {{-- Form diarahkan ke PengembalianController@store --}}
            <form action="{{ route('admin.peminjaman.kembalikan.store', $peminjaman->no_peminjaman) }}" method="POST">
                @csrf
                
                <div class="table-responsive">
                    <table class="table table-hover table-bordered">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="checkAll"></th>
                                <th>No. Dokumen</th>
                                <th>Judul Buku</th>
                                <th>Status Item</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($buku_belum_kembali as $detail)
                            <tr>
                                <td>
                                    {{-- Menggunakan ID DetailPeminjaman (PK standar 'id') sebagai value untuk proses update --}}
                                    <input type="checkbox" name="details_kembali[]" value="{{ $detail->id }}" 
                                           class="form-check-input check-item">
                                </td>
                                <td>{{ $detail->no_document ?? 'N/A' }}</td>
                                <td>{{ $detail->buku->judul ?? 'Buku Dihapus' }}</td>
                                <td><span class="badge bg-warning">{{ $detail->status_item }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center text-success fw-bold">Semua buku sudah dikembalikan!</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <hr>
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success btn-lg" id="submit-btn" 
                        {{ $buku_belum_kembali->isEmpty() ? 'disabled' : '' }}>
                        <i class="fas fa-check"></i> Proses Pengembalian
                    </button>
                    <a href="{{ route('admin.peminjaman.show', $peminjaman->no_peminjaman) }}" class="btn btn-secondary btn-lg">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const checkAll = document.getElementById('checkAll');
        const checkItems = document.querySelectorAll('.check-item');
        const submitBtn = document.getElementById('submit-btn');

        // Logic Check/Uncheck All
        if (checkAll) {
            checkAll.addEventListener('change', function() {
                checkItems.forEach(item => {
                    item.checked = checkAll.checked;
                });
                toggleSubmitButton();
            });
        }

        // Logic Check Item
        checkItems.forEach(item => {
            item.addEventListener('change', toggleSubmitButton);
        });

        // Toggle button jika ada item yang dipilih
        function toggleSubmitButton() {
            let isChecked = false;
            checkItems.forEach(item => {
                if (item.checked) {
                    isChecked = true;
                }
            });
            if (submitBtn) {
                submitBtn.disabled = !isChecked;
            }
        }
        
        // Disable tombol submit saat pertama kali loading jika tidak ada buku
        toggleSubmitButton();
    });
</script>
@endpush
@endsection