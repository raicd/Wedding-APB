<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;

class PaketController extends Controller
{
    public function index()
    {
        return view('admin.paket.index');
    }

    // API (dipakai AJAX)
    public function api()
    {
        return Paket::latest()->get();
    }

    public function store(Request $r)
    {
        return Paket::create($r->all());
    }

    public function update(Request $r, $id)
    {
        $p = Paket::findOrFail($id);
        $p->update($r->all());
        return $p;
    }

    public function destroy($id)
    {
        Paket::findOrFail($id)->delete();
        return response()->json(['success'=>true]);
    }
}