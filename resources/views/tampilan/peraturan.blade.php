<?php // resources/views/layouts/tampilan/peraturan.blade.php ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="description" content="">
    <meta name="author" content="">

    {{-- PERBAIKAN: Gunakan asset() untuk path aset statis --}}
    <link rel="icon" type="image/png" href="{{ asset('images/LOGO STMI.png') }}">
    <title>PERPUSTAKAAN Politeknik STMI Jakarta</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,500;0,700;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- PERBAIKAN: Gunakan asset() untuk path CSS --}}
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('css/tooplate-clean-work.css') }}" rel="stylesheet">

    {{-- STYLE KHUSUS UNTUK RULE CARDS --}}
    <style>
    .rule-card {
        background: #fff;
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        height: 100%;
    }
    .rule-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
        background: linear-gradient(135deg, #f0f7ff, #ffffff);
    }
    .rule-card i {
        font-size: 2rem;
        margin-bottom: 10px;
    }
    .rule-card h6 {
        font-weight: 600;
        margin-bottom: 6px;
        color: #0d47a1;
    }
    .rule-card p {
        font-size: 0.95rem;
        color: #555;
    }
    </style>
</head>

<body>

<header class="site-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 col-12 d-flex flex-wrap">
                <p class="d-flex me-4 mb-0">
                    <i class="bi-book me-2"></i>
                    BACA BUKU
                </p>

                <p class="d-flex d-lg-block d-md-block d-none me-4 mb-0">
                    <i class="bi-clock-fill me-2"></i>
                    <strong class="me-2">Senin - Jumat</strong> 7:30 AM - 16:00 PM
                </p>
            </div>
        </div>
    </div>
</header>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        {{-- PERBAIKAN: Gunakan route() untuk link Home --}}
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            {{-- PERBAIKAN: Gunakan asset() untuk gambar logo --}}
            <img src="{{ asset('images/Logo - STMI.svg') }}" alt="Politeknik STMI Jakarta" class="logo-stmi">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    {{-- PERBAIKAN: Gunakan route() untuk Home --}}
                    <a class="nav-link" href="{{ route('home') }}">Home</a>
                </li>

                <li class="nav-item dropdown active">
                    <a class="nav-link dropdown-toggle" href="#" id="navbarLightDropdownMenuLink"
                        role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>

                    <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                        {{-- PERBAIKAN: Gunakan route() untuk tautan Profil --}}
                        <li><a class="dropdown-item" href="{{ route('tampilan.sejarah') }}">Sejarah</a></li>
                        <li><a class="dropdown-item" href="{{ route('tampilan.visi-misi') }}">Visi Misi</a></li>
                        <li><a class="dropdown-item" href="{{ route('tampilan.tujuan-fungsi') }}">Tujuan & Fungsi</a></li>
                        <li><a class="dropdown-item" href="{{ route('tampilan.struktur-organisasi') }}">Struktur Organisasi</a></li>
                        <li><a class="dropdown-item active" href="{{ route('tampilan.peraturan-tata-tertib') }}">Peraturan & Tata Tertib</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    {{-- PERBAIKAN: Gunakan route() untuk Layanan --}}
                    <a class="nav-link" href="{{ route('tampilan.layanan') }}">Layanan</a>
                </li>

                <li class="nav-item">
                    {{-- PERBAIKAN: Gunakan route() untuk E-Resources --}}
                    <a class="nav-link" href="{{ route('e-resources') }}">E-Resources</a>
                </li>

                <li class="nav-item ms-3">
                    {{-- PERBAIKAN: Gunakan route() untuk Login --}}
                    <a class="nav-link custom-btn custom-border-btn custom-btn-bg-white btn" href="{{ route('login') }}">Login Admin</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

    <main>

        <section class="banner-section d-flex justify-content-center align-items-end">
            <div class="section-overlay"></div>

            <div class="container">
                <div class="row">

                    <div class="col-lg-7 col-12">
                        <h1 class="text-white mb-lg-0">Peraturan & Tata Tertib</h1>
                    </div>

                    <div class="col-lg-4 col-12 d-flex justify-content-lg-end align-items-center ms-auto">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb justify-content-center">
                                {{-- PERBAIKAN: Gunakan route() untuk Home --}}
                                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Peraturan & Tata Tertib</li>
                            </ol>
                        </nav>
                    </div>

                </div>
            </div>
        </section>

            <section class="section-padding">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-10 col-12">
                            <div class="featured-block shadow-sm p-4 rounded-4" style="background-color: #f9fafc;">
                                <h2 class="mb-4 text-center fw-bold text-primary">
                                    Peraturan dan Tata Tertib <br>Perpustakaan Politeknik STMI Jakarta
                                </h2>

                                <h5 class="fw-bold mt-4 mb-3 text-secondary">Tata Tertib Menggunakan Perpustakaan</h5>
                                <p>
                                    Untuk ketertiban, ketenangan belajar, dan pengawasan koleksi perpustakaan, setiap pemustaka wajib menaati tata tertib di bawah ini:
                                </p>

                                <ol style="margin-left: 1.2rem;">
                                    <li>Pemustaka harus berpakaian rapi dan sopan.</li>
                                    <li>Setiap pemustaka yang berkunjung ke perpustakaan wajib mengisi buku tamu.</li>
                                    <li>Pemustaka yang akan meninggalkan ruangan wajib memperhatikan barang atau buku yang dibawa keluar.</li>
                                    <li>Pemustaka tidak diperkenankan untuk:</li>
                                </ol>

                                <div class="row g-4 mt-3">
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-bag-x-fill text-danger"></i>
                                            <h6>Membawa Tas & Jaket</h6>
                                            <p>Tas, jaket, dan barang sejenis dilarang dibawa ke area baca atau koleksi.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-cup-hot-fill text-warning"></i>
                                            <h6>Membawa Makanan & Minuman</h6>
                                            <p>Dilarang membawa makanan atau minuman ke dalam ruangan perpustakaan.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-ban text-danger"></i>
                                            <h6>Merokok, Makan & Minum</h6>
                                            <p>Kegiatan merokok, makan, dan minum tidak diperbolehkan di ruang baca.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-volume-up-fill text-secondary"></i>
                                            <h6>Menimbulkan Keributan</h6>
                                            <p>Jaga ketenangan dan hindari tertawa atau berbicara keras.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-book-half text-danger"></i>
                                            <h6>Merusak Koleksi</h6>
                                            <p>Dilarang menyobek, mencoret, atau mencuri buku maupun koleksi lain.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-tools text-info"></i>
                                            <h6>Merusak Fasilitas</h6>
                                            <p>Jaga fasilitas perpustakaan agar tetap bersih dan berfungsi baik.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-person-x-fill text-primary"></i>
                                            <h6>Berpakaian Tidak Sopan</h6>
                                            <p>Hindari memakai sandal jepit, jaket, topi, atau kaos tanpa kerah.</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-lg-4">
                                        <div class="rule-card">
                                            <i class="bi bi-bookmark-x-fill text-danger"></i>
                                            <h6>Membawa Buku Pinjaman</h6>
                                            <p>Buku pribadi atau pinjaman tidak boleh dibawa ke dalam area baca.</p>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Menghapus tag style dan link yang seharusnya ada di bagian head --}}

                            </div>
                        </div>
                    </div>
                </div>
            </section>
    </main>

        <footer class="site-footer">
            <div class="container">
                <div class="row align-items-start">
                    <div class="col-lg-3 col-md-6 col-12 mb-4">
                        {{-- PERBAIKAN: Gunakan asset() --}}
                        <img src="{{ asset('images/LOGO STMI.png') }}" alt="Logo STMI" class="img-fluid mb-3" style="max-width: 150px;">
                        <h5 class="text-white fw-bold">Perpustakaan STMI Jakarta</h5>
                        <p class="text-white-50 mb-0">Melayani dengan ilmu dan integritas</p>
                    </div>

                    <div class="col-lg-4 col-md-6 col-12 mb-4">
                        <h5 class="site-footer-title mb-3"><b>Media Sosial</b></h5>
                        <ul class="list-unstyled mt-3">
                            <li class="d-flex align-items-center mb-2">
                                <a href="mailto:perpustakaan@stmi.ac.id" target="_blank" class="social-icon-link text-white fs-5 me-2">
                                <i class="bi bi-envelope-fill"></i></a>
                                <span class="text-white-50">perpustakaan@stmi.ac.id</span>
                            </li>
                            <li class="d-flex align-items-center mb-2">
                                <a href="mailto:lib.politeknikstmi@gmail.com" target="_blank" class="social-icon-link text-white fs-5 me-2">
                                <i class="bi bi-envelope-fill"></i></a>
                                <span class="text-white-50">lib.politeknikstmi@gmail.com</span>
                            </li>
                            <li class="d-flex align-items-center mb-2">
                                <a href="https://instagram.com/stmijakarta" target="_blank" class="social-icon-link text-white fs-5 me-2">
                                <i class="bi bi-instagram"></i></a>
                                <span class="text-white-50">@stmijakarta</span>
                            </li>
                            <li class="d-flex align-items-center mb-2">
                                <a href="https://instagram.com/perpus.politeknikstmijkt" target="_blank" class="social-icon-link text-white fs-5 me-2">
                                <i class="bi bi-instagram"></i></a>
                                <span class="text-white-50">@perpus.politeknikstmijkt</span>
                            </li>
                             <li class="d-flex align-items-center mb-2">
                                <a href="https://www.tiktok.com/@perpustakaan_stmijkt" target="_blank" class="social-icon-link text-white fs-5 me-2">
                                <i class="bi bi-tiktok"></i></a>
                                <span class="text-white-50">@perpustakaan_stmijkt</span>
                            </li>
                        </ul>
                        <p class="text-white-50 mt-3">Ikuti kami untuk informasi dan update terbaru.</p>
                    </div>

                    <div class="col-lg-5 col-md-6 col-12 mb-4">
                        <h5 class="site-footer-title mt-4 mb-3 text-white"><b>Jam Layanan Perpustakaan</b></h5>
                        <div class="jam-layanan">
                            <p class="mb-1"><strong>Senin – Kamis:</strong> 08:00 – 16:00 WIB</p>
                            <p class="mb-1"><strong>Istirahat:</strong> 12:00 – 13:00 WIB</p>
                            <p class="mb-1"><strong>Jum’at:</strong> 08:00 – 16:30 WIB</p>
                            <p class="mb-0"><strong>Istirahat:</strong> 11:30 – 13:00 WIB</p>
                        </div>
                    </div>
                </div>

                <div class="site-footer-bottom py-3">
                    <div class="container text-center">
                        <p class="mb-0 text-white-50">
                            © 2025 Perpustakaan Politeknik STMI Jakarta
                        </p>
                    </div>
                </div>
            </div>
        </footer>

        {{-- PERBAIKAN: Gunakan asset() untuk path JavaScript --}}
        <script src="{{ asset('js/jquery.min.js') }}"></script>
        <script src="{{ asset('js/bootstrap.min.js') }}"></script>
        <script src="{{ asset('js/jquery.backstretch.min.js') }}"></script>
        <script src="{{ asset('js/counter.js') }}"></script>
        <script src="{{ asset('js/countdown.js') }}"></script>
        <script src="{{ asset('js/init.js') }}"></script>
        <script src="{{ asset('js/modernizr.js') }}"></script>
        <script src="{{ asset('js/animated-headline.js') }}"></script>
        <script src="{{ asset('js/custom.js') }}"></script>

    </body>
</html>