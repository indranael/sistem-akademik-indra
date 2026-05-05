<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KelasControllerIndra extends Controller
{
    public function index()
    {
        $data = DB::table('kelas_indra')->get();
        return view('kelas.index', compact('data'));
    }
}
