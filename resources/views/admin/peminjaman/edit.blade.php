@extends('layouts.app')

@section('title', 'Proses Pengembalian: ' . $peminjaman->id_peminjaman)

@section('content')

<div class="container-fluid">
    <h1 class="mb-4">Proses Pengembalian Buku ID: {{ $peminjaman->id_peminjaman }}</h1>

    @if(session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
             <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Terdapat kesalahan:</h6>
             <ul class="mb-0">
                 @foreach ($errors->all() as $error)
                     <li>{{ $error }}</li>
                 @endforeach
             </ul>
        </div>
    @endif
    
    {{-- INFORMASI PENTING & DENDA --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-info-circle me-2"></i> Rincian Peminjaman
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Anggota:</strong> {{ $peminjaman->anggota->nama ?? 'N/A' }}</p>
                    <p><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->translatedFormat('d F Y') }}</p>
                    <p><strong>Batas Kembali:</strong> {{ \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->translatedFormat('d F Y') }}</p>
                </div>
                <div class="col-md-6 text-end">
                    @if ($hari_terlambat > 0)
                        <div class="alert alert-danger shadow-sm">
                            <i class="fas fa-clock me-2"></i> **TERLAMBAT!** Keterlambatan: **{{ $hari_terlambat }} hari**.
                            <br>
                            Total Denda Saat Ini: **Rp {{ number_format($total_denda, 0, ',', '.') }}**.
                        </div>
                    @else
                        <div class="alert alert-success shadow-sm">
                            <i class="fas fa-check-circle me-2"></i> Dikembalikan Tepat Waktu.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- FORM PENGEMBALIAN BUKU --}}
    <div class="card shadow mb-4">
        <div class="card-header bg-success text-white">
            <i class="fas fa-book me-2"></i> Pilih Buku yang Dikembalikan Hari Ini ({{ \Carbon\Carbon::now()->translatedFormat('d F Y') }})
        </div>
        <div class="card-body">
            
            {{-- Form akan diarahkan ke PeminjamanController@updatePengembalian --}}
            <form action="{{ route('admin.peminjaman.updatePengembalian', $peminjaman->id_peminjaman) }}" method="POST">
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
                                    {{-- PERBAIKAN KRITIS: Menggunakan Composite Key (FK_PK) --}}
                                    <input type="checkbox" 
                                           name="details_kembali[]" 
                                           value="{{ $detail->id_peminjaman }}_{{ $detail->no_document }}" 
                                           class="form-check-input check-item">
                                </td>
                                <td>{{ $detail->no_document ?? 'N/A' }}</td>
                                <td>{{ $detail->buku->judul ?? 'Buku Dihapus' }}</td>
                                <td>
                                    {{-- Status item di sini PASTI DIPINJAM --}}
                                    <span class="badge bg-warning">{{ $detail->status_item }}</span>
                                </td>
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
                        <i class="fas fa-check"></i> Proses Pengembalian Buku Terpilih
                    </button>
                    <a href="{{ route('admin.peminjaman.show', $peminjaman->id_peminjaman) }}" class="btn btn-secondary btn-lg">Kembali ke Detail</a>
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

        if (checkAll) {
            checkAll.addEventListener('change', function() {
                checkItems.forEach(item => {
                    item.checked = checkAll.checked;
                });
                toggleSubmitButton();
            });
        }

        checkItems.forEach(item => {
            item.addEventListener('change', toggleSubmitButton);
        });
        
        // Initial check to disable button if no items selected by default
        toggleSubmitButton();
    });
</script>
@endpush

@endsection