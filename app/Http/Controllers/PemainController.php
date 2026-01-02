<?php

namespace App\Http\Controllers;

use App\Models\Pemain;
use Illuminate\Http\Request;

class PemainController extends Controller
{
    public function index()
    {
        $pemains = Pemain::all();
        return view('pemain.index', compact('pemains'));
    }

    public function create()
    {
        return view('pemain.create');
    }

    public function store(Request $request)
    {
        Pemain::create($request->all());
        return redirect('/pemain');
    }
}
