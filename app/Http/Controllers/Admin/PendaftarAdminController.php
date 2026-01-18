<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;

class PendaftaranAdminController extends Controller
{
    public function index()
    {
        $pendaftarans = Pendaftaran::with('kegiatan')->latest()->get();
        return view('pages.backend.pendaftaran.index', compact('pendaftarans'));
    }
}
