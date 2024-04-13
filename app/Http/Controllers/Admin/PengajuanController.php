<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Kompetensi;
use App\Models\Prestasi;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        //looping data pengajuan
        $kegiatans = Kegiatan::orderByRaw("status_validasi = 'Tervalidasi' DESC")->orderBy('created_at', 'DESC')->get();
        $prestasis = Prestasi::orderByRaw("status_validasi = 'Tervalidasi' DESC")->orderBy('created_at', 'DESC')->get();
        $kompetensis = Kompetensi::orderByRaw("status_validasi = 'Tervalidasi' DESC")->orderBy('created_at', 'DESC')->get();
        return view('admin.pengajuan.index', \compact('kegiatans', 'prestasis', 'kompetensis'));
    }
}
