<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KurikulumControllerIndra extends Controller
{
    public function index()
    {
        $data = DB::table('kurikulum_indra')->get();
        return view('kurikulum.index', compact('data'));
    }
}
