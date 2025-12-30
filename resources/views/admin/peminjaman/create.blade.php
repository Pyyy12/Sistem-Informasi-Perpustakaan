@extends('layouts.app')

@section('title', 'Buat Transaksi Peminjaman Baru')

{{-- Select2 CSS untuk pencarian anggota yang lebih baik --}}
@section('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    /* Menyesuaikan tampilan Select2 agar cocok dengan Bootstrap 5 */
    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: var(--moderate-blue-light);
    }
    .select2-container--bootstrap-5 .select2-selection {
        border-color: #ced4da;
    }
    /* Pastikan dropdown Select2 tampil di atas elemen lain */
    .select2-container {
        z-index: 1050; 
    }
</style>
@endsection

@section('content')

    <h1 class="mb-4">Buat Transaksi Peminjaman Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-file-alt me-2"></i> Formulir Peminjaman
        </div>
        <div class="card-body">
            {{-- Form ini akan diarahkan ke admin.peminjaman.store --}}
            <form action="{{ route('admin.peminjaman.store') }}" method="POST" id="peminjaman-form">
                @csrf
                
                {{-- Penanganan Error Server-side --}}
                @if ($errors->any())
                    <div class="alert alert-danger shadow-sm">
                        <h6 class="alert-heading"><i class="fas fa-exclamation-triangle me-2"></i> Terdapat kesalahan input:</h6>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                {{-- INFORMASI ANGGOTA & TANGGAL --}}
                <h4 class="mb-3 text-primary"><i class="fas fa-user-check me-2"></i> Detail Anggota & Waktu</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="anggota_id" class="form-label">Pilih Anggota <span class="text-danger">*</span></label>
                        {{-- Field ini menggunakan Select2 --}}
                        <select class="form-select select2-anggota @error('anggota_id') is-invalid @enderror" id="anggota_id" name="anggota_id" required>
                            <option value="">-- Cari Anggota (Nama/No. Anggota) --</option>
                            @foreach ($anggota as $item)
                                {{-- VALUE: Menggunakan no_anggota (PK Anggota) --}}
                                <option value="{{ $item->no_anggota }}" {{ old('anggota_id') == $item->no_anggota ? 'selected' : '' }}>
                                    [No: {{ $item->no_anggota }}] {{ $item->nama }} 
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Tanggal Pinjam</label>
                        {{-- ASUMSI: $tanggal_pinjam dikirim dari controller --}}
                        <input type="text" class="form-control" value="{{ $tanggal_pinjam }}" readonly> 
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Batas Kembali (7 Hari)</label>
                        {{-- ASUMSI: $tanggal_kembali dikirim dari controller --}}
                        <input type="text" class="form-control" value="{{ $tanggal_kembali }}" readonly>
                    </div>
                </div>

                <hr class="my-4">

                {{-- INFORMASI BUKU (Dinamis) --}}
                <h4 class="mb-3 text-primary"><i class="fas fa-book-reader me-2"></i> Buku yang Dipinjam</h4>
                <div id="buku-list">
                    
                    {{-- 1. Blok Buku Awal (Index 0) --}}
                    <div class="buku-item" data-index="0">
                        <div class="row g-2 mb-3">
                            <div class="col-md-10">
                                <label class="form-label">Pilih Buku 1 <span class="text-danger">*</span></label>
                                <select class="form-select @if($errors->has('buku_dipinjam.0')) is-invalid @endif" 
                                         name="buku_dipinjam[0]" required>
                                    <option value="">-- Pilih Buku --</option>
                                    @foreach ($buku as $book)
                                        {{-- KRITIS: VALUE diubah menjadi $book->no_document --}}
                                        <option value="{{ $book->no_document }}" {{ old('buku_dipinjam.0') == $book->no_document ? 'selected' : '' }}>
                                            ({{ $book->kode_panggil ?? 'N/A' }}) {{ $book->judul }} - Stok: {{ $book->jumlah_dokumen }}
                                        </option>
                                    @endforeach
                                </select>
                                @if($errors->has('buku_dipinjam.0')) 
                                    <div class="invalid-feedback">{{ $errors->first('buku_dipinjam.0') }}</div>
                                @endif
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="button" class="btn btn-outline-danger w-100 remove-buku-item" disabled>
                                    <i class="fas fa-times"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    {{-- 2. Tampilkan sisa old input (jika ada error) --}}
                    @if(old('buku_dipinjam'))
                        @foreach(old('buku_dipinjam') as $index => $book_no_document)
                            @if ($index > 0)
                                <div class="buku-item" data-index="{{ $index }}">
                                    <div class="row g-2 mb-3">
                                        <div class="col-md-10">
                                            <label class="form-label">Pilih Buku {{ $index + 1 }} <span class="text-danger">*</span></label>
                                            <select class="form-select @if($errors->has('buku_dipinjam.'.$index)) is-invalid @endif" 
                                                     name="buku_dipinjam[{{ $index }}]" required>
                                                <option value="">-- Pilih Buku --</option>
                                                @foreach ($buku as $book)
                                                    {{-- KRITIS: VALUE old input diubah menjadi $book->no_document --}}
                                                    <option value="{{ $book->no_document }}" {{ $book_no_document == $book->no_document ? 'selected' : '' }}>
                                                        ({{ $book->kode_panggil ?? 'N/A' }}) {{ $book->judul }} - Stok: {{ $book->jumlah_tersedia }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @if($errors->has('buku_dipinjam.'.$index)) 
                                                <div class="invalid-feedback">{{ $errors->first('buku_dipinjam.'.$index) }}</div>
                                            @endif
                                        </div>
                                        <div class="col-md-2 d-flex align-items-end">
                                            <button type="button" class="btn btn-outline-danger w-100 remove-buku-item">
                                                <i class="fas fa-times"></i> Hapus
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    @endif
                </div>
                
                <button type="button" class="btn btn-info mb-4" id="add-buku-item"><i class="fas fa-plus"></i> Tambah Buku Lain</button>

                <hr class="my-4">
                
                <div class="d-flex justify-content-start">
                    <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-paper-plane"></i> Proses Peminjaman</button>
                    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-secondary btn-lg ms-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
{{-- Load JQuery dan Select2 --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    // FUNGSI UTAMA UNTUK MENGAMBIL OPSI BUKU AGAR BISA DIGUNAKAN DI JS
    const getBukuOptions = () => {
        // Ambil HTML options dari select buku pertama (template)
        const templateSelect = document.querySelector('select[name="buku_dipinjam[0]"]');
        return templateSelect ? templateSelect.innerHTML : '';
    };

    $(document).ready(function() {
        // --- INISIALISASI SELECT2 UNTUK ANGGOTA ---
        $('#anggota_id').select2({
            theme: "bootstrap-5",
            width: $(this).data('width') ? $(this).data('width') : $(this).hasClass('w-100') ? '100%' : 'style',
            placeholder: "-- Cari Anggota (Nama/No. Anggota) --",
            allowClear: true,
            dropdownParent: $('#anggota_id').parent(), 
            dropdownCssClass: "select2-dropdown",
        });

        const bukuList = document.getElementById('buku-list');
        const addBookBtn = document.getElementById('add-buku-item');
        
        const existingOptionsHtml = getBukuOptions();
        
        // Tentukan lastIndex berdasarkan jumlah item yang sudah ada
        let lastIndex = bukuList.children.length; 
        
        // --- TEMPLATE UNTUK INPUT BARU (Menggunakan Select) ---
        const getBukuTemplate = (index) => {
            return `
                <div class="buku-item" data-index="${index}">
                    <div class="row g-2 mb-3">
                        <div class="col-md-10">
                            <label class="form-label">Pilih Buku ${index + 1} <span class="text-danger">*</span></label>
                            <select class="form-select" name="buku_dipinjam[${index}]" required>
                                ${existingOptionsHtml}
                            </select>
                            <div class="invalid-feedback"></div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="button" class="btn btn-outline-danger w-100 remove-buku-item">
                                <i class="fas fa-times"></i> Hapus
                            </button>
                        </div>
                    </div>
                </div>
            `;
        };

        // --- HANDLER TAMBAH BUKU ---
        addBookBtn.addEventListener('click', function() {
            const index = lastIndex++;
            const newItem = document.createElement('div');
            newItem.innerHTML = getBukuTemplate(index);
            bukuList.appendChild(newItem.firstElementChild);
            
            updateLabelsAndNames();
        });

        // --- HANDLER HAPUS BUKU ---
        bukuList.addEventListener('click', function(e) {
            const removeBtn = e.target.closest('.remove-buku-item');
            if (removeBtn && !removeBtn.disabled) {
                removeBtn.closest('.buku-item').remove();
                updateLabelsAndNames();
            }
        });
        
        // --- FUNGSI UPDATE LABEL DAN NAME INDEX ---
        function updateLabelsAndNames() {
            Array.from(bukuList.children).forEach((item, idx) => {
                const selectElement = item.querySelector('select');
                const removeBtn = item.querySelector('.remove-buku-item');
                
                item.dataset.index = idx;
                
                const label = item.querySelector('.form-label');
                if (label) {
                    label.innerHTML = `Pilih Buku ${idx + 1} <span class="text-danger">*</span>`;
                }

                if (selectElement) {
                    selectElement.name = `buku_dipinjam[${idx}]`;
                    selectElement.classList.remove('is-invalid');
                }
                
                if (removeBtn) {
                    removeBtn.disabled = (idx === 0);
                }
            });
            lastIndex = bukuList.children.length;
        }
        
        // --- VALIDASI AKHIR SEBELUM SUBMIT (Client-side Duplication Check) ---
        document.getElementById('peminjaman-form').addEventListener('submit', function(e) {
            let selectedBookIds = [];
            let isDuplicate = false;
            let allValid = true;
            
            bukuList.querySelectorAll('select').forEach(select => {
                const bookId = select.value;
                
                // Reset invalid class
                select.classList.remove('is-invalid');
                
                // 1. Cek apakah ada yang kosong
                if (!bookId) {
                    select.classList.add('is-invalid');
                    allValid = false;
                } 
                // 2. Cek Duplikasi ID
                else if (selectedBookIds.includes(bookId)) {
                    select.classList.add('is-invalid');
                    isDuplicate = true;
                    allValid = false;
                } else {
                    selectedBookIds.push(bookId);
                }
            });

            if (!allValid) {
                e.preventDefault();
                alert(isDuplicate ? 
                    'Terdapat Nomor Dokumen Buku yang dipilih lebih dari satu kali. Duplikasi tidak diizinkan dalam satu transaksi peminjaman.' : 
                    'Harap lengkapi semua pilihan buku.');
            }
        });
    });
</script>
@endpush