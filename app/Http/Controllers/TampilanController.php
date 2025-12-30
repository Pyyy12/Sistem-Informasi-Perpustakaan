<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class TampilanController extends Controller
{
    /**
     * Halaman Home utama.
     */
    public function index(): View
    {
        return view('welcome');
    }

    /**
     * Merujuk langsung ke folder: resources/views/tampilan/
     */

    public function sejarah(): View
    {
        // Sebelumnya: layout.tampilan.sejarah
        return view('tampilan.sejarah');
    }

    public function visiMisi(): View
    {
        return view('tampilan.visi_misi');
    }

    public function tujuanFungsi(): View
    {
        return view('tampilan.tujuan_fungsi');
    }

    public function strukturOrganisasi(): View
    {
        return view('tampilan.struktur');
    }

    public function peraturanTataTertib(): View
    {
        return view('tampilan.peraturan');
    }
    
    public function layanan(): View
    {
        return view('tampilan.layanan');
    }

    public function eResources(): View
    {
        return view('tampilan.e-resources');
    }
}