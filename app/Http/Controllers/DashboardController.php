<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    #Landing Page desa
    public function index()
    {
        return view('layout.desa');
    }

    public function visimisi()
    {
        return view('layout.visimisi');
    }
    
    public function berita1()
    {
        return view('layout.DetailBerita1');
    }
    #End Landing Page desa

    #Controller Admin Desa
    #DASHBOARD
    public function indexDesa()
    {
        return view('backend.dashboard');
    }
    #END DASHBOARD

    #BERITA
    public function indexBerita()
    {
        return view('backend.admin.beritaDesa.index');
    }

    public function tambahBerita()
    {
        return view('backend.admin.beritaDesa.tambah');
    }

    public function updateBerita()
    {
        return view('backend.admin.beritaDesa.update');
    }
    #END BERITA
    #End Controller Admin Desa
}
