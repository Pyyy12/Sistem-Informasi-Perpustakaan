@extends('layouts.app')

@section('title', 'Tambah Koleksi Buku Baru')

@section('content')

    <h1 class="mb-4"><i class="fas fa-plus-circle me-2 text-primary"></i> Tambah Koleksi Buku Baru</h1>

    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white fw-bold">
            Formulir Metadata dan Detail Lengkap Buku
        </div>
        <div class="card-body">
            <form action="{{ route('admin.buku.store') }}" method="POST">
                @csrf
                
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <h6 class="alert-heading">Terdapat kesalahan input:</h6>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                {{-- ============================================== --}}
                {{-- BAGIAN 1: INFORMASI UTAMA & STOK --}}
                {{-- ============================================== --}}
                <h4 class="mb-3 text-primary"><i class="fas fa-info-circle me-2"></i> Informasi Utama & Stok</h4>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="judul" class="form-label">Judul Utama <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('judul') is-invalid @enderror" id="judul" name="judul" value="{{ old('judul') }}" required>
                        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="jumlah_dokumen" class="form-label">Total Stok Eksemplar <span class="text-danger">*</span></label>
                        <input type="number" class="form-control @error('jumlah_dokumen') is-invalid @enderror" id="jumlah_dokumen" name="jumlah_dokumen" value="{{ old('jumlah_dokumen', 1) }}" min="1" required>
                        @error('jumlah_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="kode_panggil" class="form-label">Kode Panggil (Call Number)</label>
                        <input type="text" class="form-control @error('kode_panggil') is-invalid @enderror" id="kode_panggil" name="kode_panggil" value="{{ old('kode_panggil') }}">
                        @error('kode_panggil') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                {{-- ============================================== --}}
                {{-- BAGIAN 2: METADATA LENGKAP --}}
                {{-- ============================================== --}}
                <hr class="my-4">
                <h4 class="mb-3 text-primary"><i class="fas fa-tags me-2"></i> Detail Metadata</h4>
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="penulis" class="form-label">Nama Penulis</label>
                        <input type="text" class="form-control @error('penulis') is-invalid @enderror" id="penulis" name="penulis" value="{{ old('penulis') }}">
                        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="penulis_badan" class="form-label">Penulis Badan (Institusi)</label>
                        <input type="text" class="form-control @error('penulis_badan') is-invalid @enderror" id="penulis_badan" name="penulis_badan" value="{{ old('penulis_badan') }}">
                        @error('penulis_badan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="pertanggungjawaban" class="form-label">Pernyataan Tanggung Jawab</label>
                        <input type="text" class="form-control @error('pertanggungjawaban') is-invalid @enderror" id="pertanggungjawaban" name="pertanggungjawaban" value="{{ old('pertanggungjawaban') }}">
                        @error('pertanggungjawaban') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="nama_penerbit" class="form-label">Nama Penerbit</label>
                        <input type="text" class="form-control @error('nama_penerbit') is-invalid @enderror" id="nama_penerbit" name="nama_penerbit" value="{{ old('nama_penerbit') }}">
                        @error('nama_penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="lokasi_penerbit" class="form-label">Lokasi Penerbitan</label>
                        <input type="text" class="form-control @error('lokasi_penerbit') is-invalid @enderror" id="lokasi_penerbit" name="lokasi_penerbit" value="{{ old('lokasi_penerbit') }}">
                        @error('lokasi_penerbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                        <input type="number" class="form-control @error('tahun_terbit') is-invalid @enderror" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" min="1900" max="{{ date('Y') }}">
                        @error('tahun_terbit') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="edisi" class="form-label">Edisi</label>
                        <input type="text" class="form-control @error('edisi') is-invalid @enderror" id="edisi" name="edisi" value="{{ old('edisi') }}">
                        @error('edisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="seri" class="form-label">Seri</label>
                        <input type="text" class="form-control @error('seri') is-invalid @enderror" id="seri" name="seri" value="{{ old('seri') }}">
                        @error('seri') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="bahasa_teks" class="form-label">Bahasa Teks</label>
                        <input type="text" class="form-control @error('bahasa_teks') is-invalid @enderror" id="bahasa_teks" name="bahasa_teks" value="{{ old('bahasa_teks') }}">
                        @error('bahasa_teks') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="judul_pararel" class="form-label">Judul Pararel</label>
                        <input type="text" class="form-control @error('judul_pararel') is-invalid @enderror" id="judul_pararel" name="judul_pararel" value="{{ old('judul_pararel') }}">
                        @error('judul_pararel') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="judul_lain" class="form-label">Judul Lain</label>
                        <input type="text" class="form-control @error('judul_lain') is-invalid @enderror" id="judul_lain" name="judul_lain" value="{{ old('judul_lain') }}">
                        @error('judul_lain') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                
                {{-- ============================================== --}}
                {{-- BAGIAN 3: KLASIFIKASI & DESKRIPSI (Kategori Dropdown) --}}
                {{-- ============================================== --}}
                <hr class="my-4">
                <h4 class="mb-3 text-primary"><i class="fas fa-map-marker-alt me-2"></i> Klasifikasi & Lokasi</h4>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                        <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                            <option value="" disabled {{ old('kategori') == null ? 'selected' : '' }}>Pilih Jenis Koleksi</option>
                            <option value="Buku" {{ old('kategori') == 'Buku' ? 'selected' : '' }}>Buku</option>
                            <option value="Jurnal" {{ old('kategori') == 'Jurnal' ? 'selected' : '' }}>Jurnal</option>
                            <option value="Tugas Akhir" {{ old('kategori') == 'Tugas Akhir' ? 'selected' : '' }}>Tugas Akhir</option>
                        </select>
                        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="subyek" class="form-label">Subyek</label>
                        <input type="text" class="form-control @error('subyek') is-invalid @enderror" id="subyek" name="subyek" value="{{ old('subyek') }}">
                        @error('subyek') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="lokasi_dokumen" class="form-label">Lokasi Dokumen Fisik</label>
                        <input type="text" class="form-control @error('lokasi_dokumen') is-invalid @enderror" id="lokasi_dokumen" name="lokasi_dokumen" value="{{ old('lokasi_dokumen') }}">
                        @error('lokasi_dokumen') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi_fisik" class="form-label">Deskripsi Fisik</label>
                    <input type="text" class="form-control @error('deskripsi_fisik') is-invalid @enderror" id="deskripsi_fisik" name="deskripsi_fisik" value="{{ old('deskripsi_fisik') }}" placeholder="Contoh: 300 hlm.; 21 cm.">
                    @error('deskripsi_fisik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="catatan_umum" class="form-label">Catatan Umum</label>
                        <textarea class="form-control @error('catatan_umum') is-invalid @enderror" id="catatan_umum" name="catatan_umum" rows="2">{{ old('catatan_umum') }}</textarea>
                        @error('catatan_umum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="catatan_isi" class="form-label">Catatan Isi (Daftar Isi Singkat)</label>
                        <textarea class="form-control @error('catatan_isi') is-invalid @enderror" id="catatan_isi" name="catatan_isi" rows="2">{{ old('catatan_isi') }}</textarea>
                        @error('catatan_isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                
                {{-- ============================================== --}}
                {{-- BAGIAN 4: ADMINISTRASI & SUMBANGAN --}}
                {{-- ============================================== --}}
                <hr class="my-4">
                <h4 class="mb-3 text-primary"><i class="fas fa-pencil-ruler me-2"></i> Administrasi</h4>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label for="tanggal_ketik" class="form-label">Tanggal Ketik (Katalog)</label>
                        <input type="date" class="form-control @error('tanggal_ketik') is-invalid @enderror" id="tanggal_ketik" name="tanggal_ketik" value="{{ old('tanggal_ketik') }}">
                        @error('tanggal_ketik') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="dokumentalis" class="form-label">Dokumentalis (Pencatat)</label>
                        <input type="text" class="form-control @error('dokumentalis') is-invalid @enderror" id="dokumentalis" name="dokumentalis" value="{{ old('dokumentalis') }}">
                        @error('dokumentalis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="buku_sumbangan" class="form-label">Status Sumbangan</label>
                        <select class="form-select @error('buku_sumbangan') is-invalid @enderror" id="buku_sumbangan" name="buku_sumbangan">
                            <option value="Tidak" {{ old('buku_sumbangan') == 'Tidak' ? 'selected' : '' }}>Tidak</option>
                            <option value="Ya" {{ old('buku_sumbangan') == 'Ya' ? 'selected' : '' }}>Ya</option>
                        </select>
                        @error('buku_sumbangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
                
                <hr class="my-4">
                <div class="d-flex justify-content-between">
                    <button type="submit" class="btn btn-success btn-lg"><i class="fas fa-save"></i> Simpan Koleksi Buku</button>
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-secondary btn-lg">Batal & Kembali</a>
                </div>
            </form>
        </div>
    </div>
@endsection