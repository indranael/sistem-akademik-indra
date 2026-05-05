<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class NilaiControllerIndra extends Controller
{
    public function index()
    {
        $data = DB::table('nilai_indra')->get();
        return view('nilai.index', compact('data'));
    }
}
