<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriController extends Controller
{
     public function index()
    {
        return view('pages.backend.kategori');
    }
}

