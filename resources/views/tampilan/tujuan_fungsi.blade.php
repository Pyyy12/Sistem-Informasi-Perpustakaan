<?php // resources/views/layouts/tampilan/tujuan_fungsi.blade.php ?>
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

        {{-- PERBAIKAN: Gunakan asset() untuk path CSS --}}
        <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
        <link href="{{ asset('css/bootstrap-icons.css') }}" rel="stylesheet">
        <link href="{{ asset('css/tooplate-clean-work.css') }}" rel="stylesheet">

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

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            {{-- PERBAIKAN: Gunakan route() untuk Home --}}
                            <a class="nav-link" href="{{ route('home') }}">Home</a>
                        </li>

                        <li class="nav-item dropdown active">
                            <a class="nav-link dropdown-toggle" href="#section_5" id="navbarLightDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profil</a>

                            <ul class="dropdown-menu dropdown-menu-light" aria-labelledby="navbarLightDropdownMenuLink">
                                {{-- PERBAIKAN: Gunakan route() untuk tautan Profil --}}
                                <li><a class="dropdown-item" href="{{ route('tampilan.sejarah') }}">Sejarah</a></li>

                                <li><a class="dropdown-item" href="{{ route('tampilan.visi-misi') }}">Visi Misi</a></li>

                                <li><a class="dropdown-item active" href="{{ route('tampilan.tujuan-fungsi') }}">Tujuan & Fungsi</a></li>

                                <li><a class="dropdown-item" href="{{ route('tampilan.struktur-organisasi') }}">Struktur Organisasi</a></li>

                                <li><a class="dropdown-item" href="{{ route('tampilan.peraturan-tata-tertib') }}">Peraturan & Tata Tertib</a></li>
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
                            <h1 class="text-white mb-lg-0">Tujuan dan Fungsi</h1>
                        </div>

                        <div class="col-lg-4 col-12 d-flex justify-content-lg-end align-items-center ms-auto">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb justify-content-center">
                                    {{-- PERBAIKAN: Gunakan route() untuk Home --}}
                                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">Tujuan dan Fungsi</li>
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
                                    Tujuan dan Fungsi Perpustakaan <br>Politeknik STMI Jakarta
                                </h2>

                                <div class="text-content" style="text-align: justify; line-height: 1.8; font-size: 1rem; color: #333;">
                                    <p><strong>Tujuan perpustakaan</strong> dalam pengembangan koleksi perpustakaan adalah sebagai berikut:</p>

                                    <ol style="margin-left: 1.2rem;">
                                        <li>Mendukung proses belajar mengajar dengan menyediakan sumber informasi yang berkualitas dan relevan.</li>
                                        <li>Mengembangkan koleksi perpustakaan sesuai dengan kebutuhan kurikulum dan perkembangan ilmu pengetahuan.</li>
                                        <li>Menyediakan layanan perpustakaan yang efisien, efektif, dan berbasis teknologi informasi serta komunikasi.</li>
                                        <li>Meningkatkan literasi informasi bagi sivitas akademika melalui program pelatihan dan bimbingan.</li>
                                        <li>Menjadi mitra strategis dalam pencapaian visi dan misi Politeknik STMI Jakarta sebagai institusi pendidikan vokasi industri yang unggul dan berdaya saing global.</li>
                                    </ol>

                                    <p class="mt-4"><strong>Fungsi perpustakaan</strong> dalam pengembangan koleksi perpustakaan meliputi:</p>

                                    <ol style="margin-left: 1.2rem;">
                                        <li><strong>Fungsi Edukatif:</strong> Menyediakan bahan pustaka yang sesuai dengan kebutuhan pemustaka.</li>
                                        <li><strong>Fungsi Informatif:</strong> Menyediakan bahan pustaka yang memuat informasi berbagai ilmu pengetahuan yang bermutu dan terbaru (up to date).</li>
                                        <li><strong>Fungsi Penelitian:</strong> Menyediakan bahan pustaka yang dapat dijadikan sebagai sumber informasi untuk penelitian ilmiah di berbagai bidang ilmu pengetahuan.</li>
                                        <li><strong>Fungsi Administratif:</strong> Melaksanakan kegiatan pencatatan, pengolahan, dan penyimpanan bahan pustaka serta menyelenggarakan layanan yang efektif dan efisien.</li>
                                        <li><strong>Fungsi Rekreatif:</strong> Menyediakan bahan pustaka bersifat rekreatif (hiburan) dan bermutu untuk mengisi waktu senggang pemustaka.</li>
                                    </ol>

                                </div>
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
                            <i class="bi bi-envelope-fill"></i>
                            </a>
                            <span class="text-white-50">perpustakaan@stmi.ac.id</span>
                        </li>

                        <li class="d-flex align-items-center mb-2">
                            <a href="mailto:lib.politeknikstmi@gmail.com" target="_blank" class="social-icon-link text-white fs-5 me-2">
                            <i class="bi bi-envelope-fill"></i>
                            </a>
                            <span class="text-white-50">lib.politeknikstmi@gmail.com</span>
                        </li>

                        <li class="d-flex align-items-center mb-2">
                            <a href="https://instagram.com/stmijakarta" target="_blank" class="social-icon-link text-white fs-5 me-2">
                            <i class="bi bi-instagram"></i>
                            </a>
                            <span class="text-white-50">@stmijakarta</span>
                        </li>

                        <li class="d-flex align-items-center mb-2">
                            <a href="https://instagram.com/perpus.politeknikstmijkt" target="_blank" class="social-icon-link text-white fs-5 me-2">
                            <i class="bi bi-instagram"></i>
                            </a>
                            <span class="text-white-50">@perpus.politeknikstmijkt</span>
                        </li>
                        
                        <li class="d-flex align-items-center mb-2">
                            <a href="https://www.tiktok.com/@perpustakaan_stmijkt" target="_blank" class="social-icon-link text-white fs-5 me-2">
                            <i class="bi bi-tiktok"></i>
                            </a>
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