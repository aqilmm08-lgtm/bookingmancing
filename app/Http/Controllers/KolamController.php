<?php

namespace App\Http\Controllers;

use App\Models\Kolam;

class KolamController extends Controller
{
    public function index()
    {
        // ambil semua data kolam
        $kolams = Kolam::all();

        // kirim ke view
        return view('kolam', compact('kolams'));
    }

    public function show(Kolam $kolam)
    {
        return view('detail', compact('kolam'));
    }
}