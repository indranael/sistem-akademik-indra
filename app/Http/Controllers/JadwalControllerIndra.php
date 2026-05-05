<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JadwalControllerIndra extends Controller
{
    public function index()
    {
        $data = DB::table('jadwal_indra')->get();
        return view('jadwal.index', compact('data'));
    }
}
