<?php

namespace App\Http\Controllers;

use App\Models\KategoriPelajaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KategoriPelajaranController extends Controller
{

    public function index()
    {

        $data = KategoriPelajaran::all();

    return view('organization.kategori_pelajaran.index', compact('data'));
    }


}
