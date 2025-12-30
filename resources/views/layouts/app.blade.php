<?php

// Pastikan file ini ada di resources/views/layouts/app.blade.php
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\URL; 

// Helper Function untuk menandai rute aktif di sidebar
if (!function_exists('is_active_route')) {
    function is_active_route($route)
    {
        $currentRouteName = Route::currentRouteName();
        $checkRoutes = is_array($route) ? $route : [$route];

        foreach ($checkRoutes as $r) {
            // Logika Wildcard (misalnya: admin.anggota.*)
            if (str_ends_with($r, '.*')) {
                $baseRoute = str_replace('.*', '', $r);
                if (str_starts_with($currentRouteName, $baseRoute . '.')) {
                    return 'active';
                }
            } elseif ($currentRouteName === $r) {
                return 'active';
            }
        }
        return '';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital - @yield('title', 'Dashboard')</title>

    {{-- Bootstrap CSS & Font Awesome Icons (Menggunakan CDN yang cepat dan terbaru) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJd/rB0zU6z79i5rS+HqE9q5qF/4s2e+Mh6zK5eT5f/n9zF2f5G5s0/O/n5A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <style>
        /* Variabel CSS untuk kemudahan pengaturan */
        :root {
            --sidebar-width: 250px;
            --sidebar-min-width: 70px;
            --navbar-height: 65px;
            --moderate-blue-dark: #004d99;
            --moderate-blue-light: #007bff;
            --main-bg: #f4f6f9;
            --highlight-accent: #ffc107;
            --transition-speed: 0.3s;
        }

        body {
            background-color: var(--main-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* --------------------------------- SIDEBAR --------------------------------- */
        .sidebar {
            width: var(--sidebar-width);
            flex-shrink: 0;
            position: fixed;
            height: 100%;
            background-color: var(--moderate-blue-dark); 
            color: #ffffff;
            overflow-y: auto;
            padding: 0;
            box-shadow: 3px 0 10px rgba(0, 0, 0, 0.2);
            transition: width var(--transition-speed);
        }
        .sidebar-header {
            background-color: var(--moderate-blue-light); 
            padding: 15px 15px; /* Sedikit dikurangi untuk memberi ruang pada logo */
            text-align: center;
            line-height: 1.2;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            position: sticky;
            top: 0;
            z-index: 10;
            transition: padding var(--transition-speed);
        }
        .sidebar-logo {
            width: 50px; /* Ukuran logo */
            height: 50px;
            margin-bottom: 5px;
            transition: all var(--transition-speed);
        }
        .sidebar-header .text-small {
            transition: opacity var(--transition-speed);
        }

        /* Sidebar Menu Items */
        .sidebar-menu-title {
            padding: 15px 15px 5px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: rgba(255, 255, 255, 0.7);
            font-weight: 600;
            transition: opacity var(--transition-speed);
        }
        .sidebar-menu-item a {
            color: #ffffff;
            padding: 10px 15px;
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: all 0.2s ease-in-out;
            border-left: 5px solid transparent;
            font-size: 0.95rem;
            white-space: nowrap;
        }
        .sidebar-menu-item a i {
            width: 25px;
            text-align: center;
            margin-right: 15px;
            transition: margin var(--transition-speed);
        }

        /* Hover & Active */
        .sidebar-menu-item a:hover {
            background-color: var(--moderate-blue-light);
            color: #fff;
        }
        .sidebar-menu-item a.active {
            background-color: var(--moderate-blue-light); 
            font-weight: 600;
            border-left-color: var(--highlight-accent);
            color: #fff;
        }

        /* --------------------------------- NAVBAR TOP --------------------------------- */
        .navbar-top {
            position: fixed; 
            top: 0;
            left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1); 
            border-bottom: none; 
            z-index: 999;
            transition: left var(--transition-speed), width var(--transition-speed);
            padding: 10px 20px;
        }
        .main-content-wrapper {
            margin-left: var(--sidebar-width);
            width: calc(100% - var(--sidebar-width));
            transition: margin-left var(--transition-speed), width var(--transition-speed);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding-top: var(--navbar-height); 
        }
        .navbar-top .navbar-brand {
            font-size: 1.25rem;
            color: var(--moderate-blue-dark) !important;
            font-weight: 700;
        }
        .toggle-btn {
            color: var(--moderate-blue-light);
            border-color: var(--moderate-blue-light);
            transition: all var(--transition-speed);
        }
        .toggle-btn:hover {
            background-color: var(--moderate-blue-light);
            color: white;
        }


        /* --------------------------------- TOGGLE STATE CSS --------------------------------- */
        .sidebar.collapsed {
            width: var(--sidebar-min-width);
        }
        .sidebar.collapsed .sidebar-header {
            padding: 20px 0;
        }
        .sidebar.collapsed .sidebar-logo {
            width: 35px; /* Logo sedikit mengecil saat collapsed */
            height: 35px;
        }
        .sidebar.collapsed .sidebar-header .text-large,
        .sidebar.collapsed .sidebar-header .text-small {
            opacity: 0; 
            height: 0;
            overflow: hidden;
            padding: 0; /* Pastikan padding juga hilang */
        }
        .sidebar.collapsed .sidebar-menu-title {
            opacity: 0; 
        }
        .sidebar.collapsed .sidebar-menu-item a span {
            display: none; 
        }
        .sidebar.collapsed .sidebar-menu-item a {
            justify-content: center;
            padding: 10px 5px;
        }
        .sidebar.collapsed .sidebar-menu-item a i {
            margin-right: 0; 
        }

        .wrapper.collapsed .main-content-wrapper {
            margin-left: var(--sidebar-min-width);
            width: calc(100% - var(--sidebar-min-width));
        }
        .wrapper.collapsed .navbar-top {
            left: var(--sidebar-min-width);
            width: calc(100% - var(--sidebar-min-width));
        }
        .toggle-btn i {
            transition: transform var(--transition-speed);
        }
        .wrapper.collapsed .toggle-btn i {
            transform: rotate(180deg);
        }

        .footer {
            margin-top: auto;
            background-color: #ffffff;
            border-top: 1px solid #e9ecef;
            padding: 15px;
            text-align: center;
            width: 100%;
        }
    </style>
    @yield('styles')
</head>

<body>

    <div class="wrapper" id="wrapper">

        {{-- ============================== SIDEBAR ============================== --}}
        <nav id="sidebar" class="sidebar">
            <div class="sidebar-header">
                {{-- LOGO STMI --}}
                <img src="{{ asset('images/LOGO STMI.png') }}" alt="Logo-STMI" class="sidebar-logo mb-1">
                
                {{-- Nama dan Subtitle --}}
                <span class="d-block fw-bold text-white fs-5 text-large">PERPUS STMI</span>
                <span class="d-block text-white text-small" style="font-size: 0.75rem;">Admin Dashboard</span>
            </div>

            <ul class="list-unstyled sidebar-menu p-0 m-0">

                <li class="sidebar-menu-title">MENU UTAMA</li>
                <li class="sidebar-menu-item">
                    {{-- Dashboard: Route 'admin.dashboard' --}}
                    <a href="{{ route('admin.dashboard') }}" class="{{ is_active_route('admin.dashboard') }}"> 
                        <i class="fas fa-chart-line fa-fw me-2"></i> <span>Dashboard</span>
                    </a>
                </li>

                <li class="sidebar-menu-title">DATA MASTER</li>
                <li class="sidebar-menu-item">
                    {{-- Data Anggota: Route 'admin.anggota.*' --}}
                    <a href="{{ route('admin.anggota.index') }}" class="{{ is_active_route('admin.anggota.*') }}">
                        <i class="fas fa-user-friends fa-fw me-2"></i> <span>Data Anggota</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    {{-- Koleksi Buku: Route 'admin.buku.*' --}}
                    <a href="{{ route('admin.buku.index') }}" class="{{ is_active_route('admin.buku.*') }}"> 
                        <i class="fas fa-book-open fa-fw me-2"></i> <span>Koleksi Buku</span>
                    </a>
                </li>

                <li class="sidebar-menu-title">TRANSAKSI</li>
                <li class="sidebar-menu-item">
                    {{-- Peminjaman & Kembali: Mencakup rute peminjaman dan pengembalian --}}
                    <a href="{{ route('admin.peminjaman.index') }}" class="{{ is_active_route(['admin.peminjaman.*', 'admin.pengembalian.*']) }}">
                        <i class="fas fa-exchange-alt fa-fw me-2"></i> <span>Peminjaman & Kembali</span>
                    </a>
                </li>
                
            </ul>
        </nav>

        {{-- ============================== MAIN CONTENT WRAPPER ============================== --}}
        <div class="main-content-wrapper">

            {{-- NAVBAR TOP BARU --}}
            <nav class="navbar navbar-top py-2 px-4">
                <div class="container-fluid">
                    
                    {{-- 1. Tombol Toggle Sidebar --}}
                    <button class="btn btn-outline-secondary toggle-btn me-3" id="sidebar-toggle" type="button">
                        <i class="fas fa-bars"></i>
                    </button>

                    {{-- 2. Judul Dinamis Navbar --}}
                    <span class="navbar-brand">
                        @yield('title', 'Admin Dashboard')
                    </span>
                    
                    <div class="dropdown ms-auto">
                        {{-- 3. Dropdown Profil/Logout --}}
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-user-circle me-1"></i>
                            
                            {{-- MENAMPILKAN NAMA USER YANG LOGIN --}}
                            @if(Auth::check())
                                {{ Auth::user()->name }}
                            @else
                                Guest
                            @endif
                            
                        </button>
                        
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profil Saya</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li>
                                {{-- Tombol Logout menggunakan route('logout') --}}
                                <form action="{{ route('logout') }}" method="POST"> 
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <main class="p-4 pt-4 flex-grow-1">

                {{-- Flash Messages --}}
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        <i class="fas fa-check-circle me-2"></i> <strong>Berhasil!</strong> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                {{-- Content Yield --}}
                @yield('content')
            </main>

            <footer class="footer text-muted">
                <p class="mb-0">Sistem Perpustakaan | &copy; {{ date('Y') }} Politeknik STMI Jakarta</p>
            </footer>
        </div>
    </div>

    {{-- Bootstrap JS Bundle --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const wrapper = document.getElementById('wrapper');

            // Cek status terakhir sidebar dari local storage
            const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (isCollapsed) {
                sidebar.classList.add('collapsed');
                wrapper.classList.add('collapsed');
            }

            toggleBtn.addEventListener('click', function () {
                sidebar.classList.toggle('collapsed');
                wrapper.classList.toggle('collapsed');

                // Simpan status ke local storage
                const newStatus = sidebar.classList.contains('collapsed');
                localStorage.setItem('sidebarCollapsed', newStatus);
            });
        });
    </script>
    @yield('scripts')
</body>

</html>